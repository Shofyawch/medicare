<?php

namespace App\Controllers;

use App\Models\LabResultModel;

class Laboratory extends BaseController
{
    protected LabResultModel $labModel;

    public function __construct()
    {
        $this->labModel = new LabResultModel();
    }

    public function index()
    {
        $labs = $this->labModel
            ->select('
                lab_results.*,
                lab_tests.label AS test_name,
                lab_tests.fluid,
                lab_tests.category,
                COALESCE(lab_results.subject_id, admissions.subject_id) AS patient_id,
                patients.gender,
                patients.anchor_age
            ')
            ->join('lab_tests', 'lab_tests.itemid = lab_results.itemid', 'left')
            ->join('admissions', 'admissions.hadm_id = lab_results.hadm_id', 'left')
            ->join('patients', 'patients.subject_id = COALESCE(lab_results.subject_id, admissions.subject_id)', 'left')
            ->orderBy('lab_results.charttime', 'DESC')
            ->orderBy('lab_results.result_id', 'DESC')
            ->paginate(10);

        return view('laboratory/index', [
            'title'       => 'Laboratorium',
            'pageHeading' => 'Laboratorium',
            'activeMenu'  => 'laboratory',
            'labs'        => $labs,
            'pager'       => $this->labModel->pager,
        ]);
    }

    public function create()
    {
        $db = db_connect();

        $admissions = $db->table('admissions a')
            ->select('a.hadm_id, a.subject_id, a.admission_type, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = a.subject_id', 'left')
            ->orderBy('a.hadm_id', 'DESC')
            ->get()
            ->getResultArray();

        $labTests = $db->table('lab_tests')
            ->orderBy('category', 'ASC')
            ->orderBy('label', 'ASC')
            ->get()
            ->getResultArray();

        return view('laboratory/create', [
            'title'       => 'Tambah Hasil Lab',
            'pageHeading' => 'Tambah Hasil Laboratorium',
            'activeMenu'  => 'laboratory',
            'admissions'  => $admissions,
            'labTests'    => $labTests,
        ]);
    }

    public function store()
    {
        $rules = [
            'hadm_id' => [
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Rawat inap (pasien) wajib dipilih.',
                    'integer'  => 'ID rawat inap tidak valid.',
                ],
            ],
            'itemid' => [
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Jenis pemeriksaan lab wajib dipilih.',
                    'integer'  => 'Jenis pemeriksaan tidak valid.',
                ],
            ],
            'charttime' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Waktu pemeriksaan wajib diisi.',
                ],
            ],
            'valuenum'        => 'permit_empty|numeric',
            'ref_range_lower' => 'permit_empty|numeric',
            'ref_range_upper' => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $hadmId = (int) $this->request->getPost('hadm_id');
        $itemId = (int) $this->request->getPost('itemid');

        $db = db_connect();
        $admission = $db->table('admissions')->where('hadm_id', $hadmId)->get()->getRowArray();
        if (!$admission) {
            return redirect()->back()->withInput()->with('error', 'Data rawat inap tidak ditemukan.');
        }

        $labTest = $db->table('lab_tests')->where('itemid', $itemId)->get()->getRowArray();
        if (!$labTest) {
            return redirect()->back()->withInput()->with('error', 'Jenis pemeriksaan lab tidak terdaftar.');
        }

        $lower = $this->request->getPost('ref_range_lower');
        $upper = $this->request->getPost('ref_range_upper');
        if ($lower !== '' && $upper !== '' && (float) $upper < (float) $lower) {
            return redirect()->back()->withInput()->with('error', 'Batas atas rujukan tidak boleh lebih kecil dari batas bawah.');
        }

        $valuenum = $this->request->getPost('valuenum');
        $valueStr = trim((string) $this->request->getPost('value'));
        if ($valueStr === '' && $valuenum !== '' && $valuenum !== null) {
            $valueStr = (string) $valuenum;
        }

        $this->labModel->insert([
            'subject_id'      => (int) $admission['subject_id'],
            'hadm_id'         => $hadmId,
            'itemid'          => $itemId,
            'charttime'       => str_replace('T', ' ', (string) $this->request->getPost('charttime')),
            'storetime'       => date('Y-m-d H:i:s'),
            'value'           => $valueStr !== '' ? $valueStr : null,
            'valuenum'        => $valuenum !== '' && $valuenum !== null ? $valuenum : null,
            'valueuom'        => trim((string) $this->request->getPost('valueuom')) ?: null,
            'ref_range_lower' => $lower !== '' && $lower !== null ? $lower : null,
            'ref_range_upper' => $upper !== '' && $upper !== null ? $upper : null,
            'flag'            => trim((string) $this->request->getPost('flag')) ?: 'Normal',
            'priority'        => trim((string) $this->request->getPost('priority')) ?: 'ROUTINE',
            'comments'        => trim((string) $this->request->getPost('comments')) ?: null,
        ]);

        return redirect()->to('/laboratory')
            ->with('success', 'Hasil pemeriksaan laboratorium berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $lab = $this->labModel->find($id);
        if (!$lab) {
            return redirect()->to('/laboratory')
                ->with('error', 'Data hasil laboratorium tidak ditemukan.');
        }

        $db = db_connect();

        $admissions = $db->table('admissions a')
            ->select('a.hadm_id, a.subject_id, a.admission_type, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = a.subject_id', 'left')
            ->orderBy('a.hadm_id', 'DESC')
            ->get()
            ->getResultArray();

        $labTests = $db->table('lab_tests')
            ->orderBy('category', 'ASC')
            ->orderBy('label', 'ASC')
            ->get()
            ->getResultArray();

        return view('laboratory/edit', [
            'title'       => 'Edit Hasil Lab',
            'pageHeading' => 'Edit Hasil Laboratorium #' . $id,
            'activeMenu'  => 'laboratory',
            'lab'         => $lab,
            'admissions'  => $admissions,
            'labTests'    => $labTests,
        ]);
    }

    public function update(int $id)
    {
        $lab = $this->labModel->find($id);
        if (!$lab) {
            return redirect()->to('/laboratory')
                ->with('error', 'Data hasil laboratorium tidak ditemukan.');
        }

        $rules = [
            'hadm_id'         => 'required|integer',
            'itemid'          => 'required|integer',
            'charttime'       => 'required',
            'valuenum'        => 'permit_empty|numeric',
            'ref_range_lower' => 'permit_empty|numeric',
            'ref_range_upper' => 'permit_empty|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $hadmId = (int) $this->request->getPost('hadm_id');
        $itemId = (int) $this->request->getPost('itemid');

        $db = db_connect();
        $admission = $db->table('admissions')->where('hadm_id', $hadmId)->get()->getRowArray();
        if (!$admission) {
            return redirect()->back()->withInput()->with('error', 'Data rawat inap tidak ditemukan.');
        }

        $labTest = $db->table('lab_tests')->where('itemid', $itemId)->get()->getRowArray();
        if (!$labTest) {
            return redirect()->back()->withInput()->with('error', 'Jenis pemeriksaan lab tidak terdaftar.');
        }

        $lower = $this->request->getPost('ref_range_lower');
        $upper = $this->request->getPost('ref_range_upper');
        if ($lower !== '' && $upper !== '' && (float) $upper < (float) $lower) {
            return redirect()->back()->withInput()->with('error', 'Batas atas rujukan tidak boleh lebih kecil dari batas bawah.');
        }

        $valuenum = $this->request->getPost('valuenum');
        $valueStr = trim((string) $this->request->getPost('value'));
        if ($valueStr === '' && $valuenum !== '' && $valuenum !== null) {
            $valueStr = (string) $valuenum;
        }

        $this->labModel->update($id, [
            'subject_id'      => (int) $admission['subject_id'],
            'hadm_id'         => $hadmId,
            'itemid'          => $itemId,
            'charttime'       => str_replace('T', ' ', (string) $this->request->getPost('charttime')),
            'value'           => $valueStr !== '' ? $valueStr : null,
            'valuenum'        => $valuenum !== '' && $valuenum !== null ? $valuenum : null,
            'valueuom'        => trim((string) $this->request->getPost('valueuom')) ?: null,
            'ref_range_lower' => $lower !== '' && $lower !== null ? $lower : null,
            'ref_range_upper' => $upper !== '' && $upper !== null ? $upper : null,
            'flag'            => trim((string) $this->request->getPost('flag')) ?: 'Normal',
            'priority'        => trim((string) $this->request->getPost('priority')) ?: 'ROUTINE',
            'comments'        => trim((string) $this->request->getPost('comments')) ?: null,
        ]);

        return redirect()->to('/laboratory')
            ->with('success', 'Hasil pemeriksaan laboratorium berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $lab = $this->labModel->find($id);
        if (!$lab) {
            return redirect()->to('/laboratory')
                ->with('error', 'Data hasil laboratorium tidak ditemukan.');
        }

        $this->labModel->delete($id);

        return redirect()->to('/laboratory')
            ->with('success', 'Hasil pemeriksaan laboratorium berhasil dihapus.');
    }
}
