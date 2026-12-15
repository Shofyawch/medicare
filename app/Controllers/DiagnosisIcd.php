<?php

namespace App\Controllers;

use App\Models\DiagnosisIcdModel;

class DiagnosisIcd extends BaseController
{
    protected DiagnosisIcdModel $diagnosisModel;

    public function __construct()
    {
        $this->diagnosisModel = new DiagnosisIcdModel();
    }

    public function index()
    {
        $diagnoses = $this->diagnosisModel
            ->select('
                diagnoses_icd.*,
                d_icd_diagnoses.long_title,
                patients.gender,
                patients.anchor_age
            ')
            ->join(
                'd_icd_diagnoses',
                'd_icd_diagnoses.icd_code = diagnoses_icd.icd_code
                AND d_icd_diagnoses.icd_version = diagnoses_icd.icd_version',
                'left'
            )
            ->join(
                'patients',
                'patients.subject_id = diagnoses_icd.subject_id',
                'left'
            )
            ->orderBy('diagnoses_icd.hadm_id', 'DESC')
            ->orderBy('diagnoses_icd.seq_num', 'ASC')
            ->paginate(10);

        return view('diagnoses_icd/index', [
            'title'       => 'Diagnosis ICD',
            'pageHeading' => 'Diagnosis ICD',
            'activeMenu'  => 'diagnoses',
            'diagnoses'   => $diagnoses,
            'pager'       => $this->diagnosisModel->pager,
        ]);
    }

    public function create()
    {
        $db = db_connect();

        $admissions = $db->table('admissions a')
            ->select('a.hadm_id, a.subject_id, a.admittime, a.admission_type, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = a.subject_id', 'left')
            ->orderBy('a.hadm_id', 'DESC')
            ->get()
            ->getResultArray();

        $icdList = $db->table('d_icd_diagnoses')
            ->orderBy('icd_version', 'DESC')
            ->orderBy('icd_code', 'ASC')
            ->get()
            ->getResultArray();

        return view('diagnoses_icd/create', [
            'title'       => 'Tambah Diagnosis ICD',
            'pageHeading' => 'Tambah Diagnosis ICD',
            'activeMenu'  => 'diagnoses',
            'admissions'  => $admissions,
            'icdList'     => $icdList,
        ]);
    }

    public function store()
    {
        $rules = [
            'hadm_id' => [
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Rawat inap wajib dipilih.',
                    'integer'  => 'ID rawat inap tidak valid.',
                ],
            ],
            'seq_num' => [
                'rules'  => 'required|integer|greater_than[0]',
                'errors' => [
                    'required'     => 'Urutan diagnosis (Seq Num) wajib diisi.',
                    'integer'      => 'Urutan diagnosis harus berupa angka.',
                    'greater_than' => 'Urutan diagnosis minimal bernilai 1.',
                ],
            ],
            'icd_selection' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kode diagnosis ICD wajib dipilih.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $hadmId = (int) $this->request->getPost('hadm_id');
        $seqNum = (int) $this->request->getPost('seq_num');
        $selection = (string) $this->request->getPost('icd_selection');
        [$icdCode, $icdVersion] = array_pad(explode('|', $selection, 2), 2, '');
        $icdVersion = (int) $icdVersion;

        $db = db_connect();

        // Pastikan rawat inap ada dan ambil subject_id-nya
        $admission = $db->table('admissions')->where('hadm_id', $hadmId)->get()->getRowArray();
        if (!$admission) {
            return redirect()->back()->withInput()->with('error', 'Data rawat inap tidak ditemukan.');
        }

        // Validasi kode ICD terdaftar di d_icd_diagnoses
        $icdExists = $db->table('d_icd_diagnoses')
            ->where('icd_code', $icdCode)
            ->where('icd_version', $icdVersion)
            ->get()
            ->getRowArray();
        if (!$icdExists) {
            return redirect()->back()->withInput()->with('error', 'Kode ICD tidak terdaftar pada master d_icd_diagnoses.');
        }

        // Cek primary key komposit (hadm_id, seq_num)
        if ($this->diagnosisModel->findComposite($hadmId, $seqNum)) {
            return redirect()->back()->withInput()->with('error', "Urutan diagnosis #$seqNum pada rawat inap #$hadmId sudah ada.");
        }

        // Cek duplikat kode ICD pada rawat inap yang sama
        $dupIcd = $db->table('diagnoses_icd')
            ->where('hadm_id', $hadmId)
            ->where('icd_code', $icdCode)
            ->where('icd_version', $icdVersion)
            ->get()
            ->getRowArray();
        if ($dupIcd) {
            return redirect()->back()->withInput()->with('error', "Kode ICD $icdCode (ICD-$icdVersion) sudah tercatat pada rawat inap #$hadmId.");
        }

        $this->diagnosisModel->insert([
            'subject_id'  => (int) $admission['subject_id'],
            'hadm_id'     => $hadmId,
            'seq_num'     => $seqNum,
            'icd_code'    => $icdCode,
            'icd_version' => $icdVersion,
        ], false);

        return redirect()->to('/diagnoses-icd')
            ->with('success', 'Data diagnosis ICD berhasil ditambahkan.');
    }

    public function edit(int $hadmId, int $seqNum)
    {
        $diagnosis = $this->diagnosisModel->findComposite($hadmId, $seqNum);
        if (!$diagnosis) {
            return redirect()->to('/diagnoses-icd')
                ->with('error', 'Data diagnosis ICD tidak ditemukan.');
        }

        $db = db_connect();
        $icdList = $db->table('d_icd_diagnoses')
            ->orderBy('icd_version', 'DESC')
            ->orderBy('icd_code', 'ASC')
            ->get()
            ->getResultArray();

        return view('diagnoses_icd/edit', [
            'title'       => 'Edit Diagnosis ICD',
            'pageHeading' => 'Edit Diagnosis ICD',
            'activeMenu'  => 'diagnoses',
            'diagnosis'   => $diagnosis,
            'icdList'     => $icdList,
        ]);
    }

    public function update(int $hadmId, int $seqNum)
    {
        $diagnosis = $this->diagnosisModel->findComposite($hadmId, $seqNum);
        if (!$diagnosis) {
            return redirect()->to('/diagnoses-icd')
                ->with('error', 'Data diagnosis ICD tidak ditemukan.');
        }

        $rules = [
            'seq_num' => [
                'rules'  => 'required|integer|greater_than[0]',
                'errors' => [
                    'required'     => 'Urutan diagnosis wajib diisi.',
                    'integer'      => 'Urutan diagnosis harus berupa angka.',
                    'greater_than' => 'Urutan diagnosis minimal bernilai 1.',
                ],
            ],
            'icd_selection' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kode diagnosis ICD wajib dipilih.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $newSeqNum = (int) $this->request->getPost('seq_num');
        $selection = (string) $this->request->getPost('icd_selection');
        [$icdCode, $icdVersion] = array_pad(explode('|', $selection, 2), 2, '');
        $icdVersion = (int) $icdVersion;

        $db = db_connect();

        $icdExists = $db->table('d_icd_diagnoses')
            ->where('icd_code', $icdCode)
            ->where('icd_version', $icdVersion)
            ->get()
            ->getRowArray();
        if (!$icdExists) {
            return redirect()->back()->withInput()->with('error', 'Kode ICD tidak terdaftar pada master d_icd_diagnoses.');
        }

        if ($newSeqNum !== $seqNum && $this->diagnosisModel->findComposite($hadmId, $newSeqNum)) {
            return redirect()->back()->withInput()->with('error', "Urutan diagnosis #$newSeqNum pada rawat inap #$hadmId sudah digunakan.");
        }

        $dupIcd = $db->table('diagnoses_icd')
            ->where('hadm_id', $hadmId)
            ->where('icd_code', $icdCode)
            ->where('icd_version', $icdVersion)
            ->where('seq_num !=', $seqNum)
            ->get()
            ->getRowArray();
        if ($dupIcd) {
            return redirect()->back()->withInput()->with('error', "Kode ICD $icdCode (ICD-$icdVersion) sudah tercatat pada rawat inap #$hadmId.");
        }

        $this->diagnosisModel->updateComposite($hadmId, $seqNum, [
            'seq_num'     => $newSeqNum,
            'icd_code'    => $icdCode,
            'icd_version' => $icdVersion,
        ]);

        return redirect()->to('/diagnoses-icd')
            ->with('success', 'Data diagnosis ICD berhasil diperbarui.');
    }

    public function delete(int $hadmId, int $seqNum)
    {
        $diagnosis = $this->diagnosisModel->findComposite($hadmId, $seqNum);
        if (!$diagnosis) {
            return redirect()->to('/diagnoses-icd')
                ->with('error', 'Data diagnosis ICD tidak ditemukan.');
        }

        $this->diagnosisModel->deleteComposite($hadmId, $seqNum);

        return redirect()->to('/diagnoses-icd')
            ->with('success', 'Data diagnosis ICD berhasil dihapus.');
    }
}
