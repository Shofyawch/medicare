<?php

namespace App\Controllers;

use App\Libraries\FarmasiClient;
use Config\Farmasi;

/**
 * Halaman resep RS: dokter menulis resep (obat dipilih dari katalog farmasi)
 * lalu resep dikirim ke Klinik Farmasi lewat API.
 */
class ResepFarmasi extends BaseController
{
    public function index()
    {
        $daftar = db_connect()->table('prescriptions pr')
            ->select('pr.*, p.nik, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = pr.subject_id', 'left')
            ->orderBy('pr.prescription_id', 'DESC')
            ->get()->getResultArray();

        return view('integrasi/resep_index', [
            'title'       => 'Resep ke Farmasi',
            'pageHeading' => 'Resep ke Farmasi',
            'activeMenu'  => 'resep-farmasi',
            'daftar'      => $daftar,
        ]);
    }

    public function create()
    {
        $katalog = (new FarmasiClient())->katalogObat();

        return view('integrasi/resep_create', [
            'title'       => 'Tulis Resep',
            'pageHeading' => 'Tulis Resep Farmasi',
            'activeMenu'  => 'resep-farmasi',
            'patients'    => db_connect()->table('patients')->select('subject_id, nik, gender, anchor_age')
                ->where('nik IS NOT NULL')->orderBy('subject_id')->get()->getResultArray(),
            'obat'        => $katalog['ok'] ? ($katalog['data']['data'] ?? []) : [],
            'errorObat'   => $katalog['ok'] ? null : $katalog['error'],
        ]);
    }

    public function store()
    {
        $subjectId  = (int) $this->request->getPost('subject_id');
        $namaDokter = trim((string) $this->request->getPost('nama_dokter'));

        $obat       = (array) $this->request->getPost('obat');        // "KODE|Nama"
        $jumlah     = (array) $this->request->getPost('jumlah');
        $dosis      = (array) $this->request->getPost('dosis');
        $frekuensi  = (array) $this->request->getPost('frekuensi');
        $durasi     = (array) $this->request->getPost('durasi_hari');
        $aturan     = (array) $this->request->getPost('aturan_pakai');

        $items = [];
        foreach ($obat as $i => $o) {
            if ($o === '' || $o === null) {
                continue;
            }
            [$kode, $nama] = array_pad(explode('|', $o, 2), 2, $o);
            if ((int) ($jumlah[$i] ?? 0) <= 0 || trim($dosis[$i] ?? '') === '' || trim($frekuensi[$i] ?? '') === '') {
                return redirect()->back()->withInput()->with('error', "Obat $nama: jumlah, dosis, dan frekuensi wajib diisi.");
            }
            $items[] = [
                'kode_obat'    => $kode,
                'nama_obat'    => $nama,
                'jumlah'       => (int) $jumlah[$i],
                'dosis'        => trim($dosis[$i]),
                'frekuensi'    => trim($frekuensi[$i]),
                'durasi_hari'  => ($durasi[$i] ?? '') !== '' ? (int) $durasi[$i] : null,
                'aturan_pakai' => trim($aturan[$i] ?? '') ?: null,
            ];
        }

        if (! $subjectId || $namaDokter === '' || ! $items) {
            return redirect()->back()->withInput()->with('error', 'Pasien, nama dokter, dan minimal 1 obat wajib diisi.');
        }

        $db = db_connect();
        $db->transStart();
        $db->table('prescriptions')->insert([
            'subject_id'   => $subjectId,
            'hadm_id'      => $this->request->getPost('hadm_id') ?: null,
            'nama_dokter'  => $namaDokter,
            'diagnosa_icd' => trim((string) $this->request->getPost('diagnosa_icd')) ?: null,
        ]);
        $id = (int) $db->insertID('prescriptions_prescription_id_seq');
        foreach ($items as $item) {
            $db->table('prescription_items')->insert($item + ['prescription_id' => $id]);
        }
        $db->transComplete();

        // langsung kirim ke farmasi
        return $this->kirim($id);
    }

    public function detail(int $id)
    {
        $db    = db_connect();
        $resep = $db->table('prescriptions pr')
            ->select('pr.*, p.nik, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = pr.subject_id', 'left')
            ->where('pr.prescription_id', $id)->get()->getRowArray();

        if (! $resep) {
            return redirect()->to('/resep-farmasi')->with('error', 'Resep tidak ditemukan.');
        }

        return view('integrasi/resep_detail', [
            'title'       => 'Resep RS #' . $id,
            'pageHeading' => 'Detail Resep #' . $id,
            'activeMenu'  => 'resep-farmasi',
            'resep'       => $resep,
            'items'       => $db->table('prescription_items')->where('prescription_id', $id)->get()->getResultArray(),
        ]);
    }

    /** POST /resep-farmasi/{id}/kirim — kirim resep ke API farmasi */
    public function kirim(int $id)
    {
        $db    = db_connect();
        $resep = $db->table('prescriptions pr')
            ->select('pr.*, p.nik')
            ->join('patients p', 'p.subject_id = pr.subject_id', 'left')
            ->where('pr.prescription_id', $id)->get()->getRowArray();

        if (empty($resep['nik'])) {
            return redirect()->to('/resep-farmasi/' . $id)->with('error', 'Pasien belum punya NIK, resep tidak bisa dikirim.');
        }

        $items = $db->table('prescription_items')->where('prescription_id', $id)->get()->getResultArray();

        $payload = [
            'rs_prescription_id' => (int) $resep['prescription_id'],
            'rs_hadm_id'         => $resep['hadm_id'] ? (int) $resep['hadm_id'] : null,
            'nik'                => trim($resep['nik']),
            'nama_dokter'        => $resep['nama_dokter'],
            'asal_faskes'        => config(Farmasi::class)->namaRs,
            'diagnosa_icd'       => $resep['diagnosa_icd'],
            'items'              => array_map(static fn ($i) => [
                'kode_obat'    => $i['kode_obat'],
                'jumlah'       => (int) $i['jumlah'],
                'dosis'        => $i['dosis'],
                'frekuensi'    => $i['frekuensi'],
                'durasi_hari'  => $i['durasi_hari'] ? (int) $i['durasi_hari'] : null,
                'aturan_pakai' => $i['aturan_pakai'],
            ], $items),
        ];

        $hasil = (new FarmasiClient())->kirimResep($payload);

        // 201 = diterima, 409 = sudah pernah dikirim (anggap terkirim)
        if ($hasil['ok'] || $hasil['code'] === 409) {
            $db->table('prescriptions')->where('prescription_id', $id)->update([
                'status_farmasi'   => in_array($resep['status_farmasi'], ['belum_dikirim', 'gagal_kirim'], true) ? 'terkirim' : $resep['status_farmasi'],
                'farmasi_no_resep' => $hasil['data']['data']['no_resep'] ?? $resep['farmasi_no_resep'],
                'catatan_farmasi'  => null,
            ]);

            return redirect()->to('/resep-farmasi/' . $id)
                ->with('success', 'Resep terkirim ke farmasi ✔ No. resep farmasi: ' . ($hasil['data']['data']['no_resep'] ?? '-'));
        }

        $db->table('prescriptions')->where('prescription_id', $id)->update([
            'status_farmasi'  => 'gagal_kirim',
            'catatan_farmasi' => mb_substr((string) $hasil['error'], 0, 1000),
        ]);

        return redirect()->to('/resep-farmasi/' . $id)->with('error', 'Gagal kirim ke farmasi: ' . $hasil['error']);
    }

    /** POST /resep-farmasi/{id}/cek — ambil status terbaru dari farmasi */
    public function cek(int $id)
    {
        $db    = db_connect();
        $resep = $db->table('prescriptions')->where('prescription_id', $id)->get()->getRowArray();

        if (empty($resep['farmasi_no_resep'])) {
            return redirect()->to('/resep-farmasi/' . $id)->with('error', 'Resep belum punya nomor dari farmasi.');
        }

        $hasil = (new FarmasiClient())->cekResep($resep['farmasi_no_resep']);
        if (! $hasil['ok']) {
            return redirect()->to('/resep-farmasi/' . $id)->with('error', 'Gagal cek status: ' . $hasil['error']);
        }

        $status = $hasil['data']['data']['status'] ?? null;
        $peta   = ['diterima' => 'terkirim', 'diproses' => 'diproses', 'siap_diambil' => 'siap_diambil', 'diserahkan' => 'diserahkan', 'ditolak' => 'ditolak'];
        if (isset($peta[$status])) {
            $db->table('prescriptions')->where('prescription_id', $id)->update([
                'status_farmasi'  => $peta[$status],
                'catatan_farmasi' => $hasil['data']['data']['alasan_ditolak'] ?? null,
            ]);
        }

        return redirect()->to('/resep-farmasi/' . $id)->with('success', 'Status di farmasi: ' . str_replace('_', ' ', (string) $status));
    }
}
