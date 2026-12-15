<?php

namespace App\Controllers;

use App\Models\AdmissionModel;
use App\Models\PatientModel;

class Admissions extends BaseController
{
    protected $admissionModel;

    public function __construct()
    {
        $this->admissionModel = new AdmissionModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Rawat Inap',
            'pageHeading' => 'Rawat Inap',
            'activeMenu' => 'admissions',

            'admissions' => $this->admissionModel
                ->select('admissions.*, patients.gender, patients.anchor_age')
                ->join(
                    'patients',
                    'patients.subject_id = admissions.subject_id',
                    'left'
                )
                ->orderBy('admissions.hadm_id', 'DESC')
                ->paginate(10),

            'pager' => $this->admissionModel->pager,
        ];

        return view('admissions/index', $data);
    }

    public function create()
{
    $patientModel = new PatientModel();

    $data = [
        'title' => 'Tambah Rawat Inap',
        'pageHeading' => 'Tambah Rawat Inap',
        'activeMenu' => 'admissions',
        'patients' => $patientModel
            ->orderBy('subject_id', 'ASC')
            ->findAll(),
    ];

    return view('admissions/create', $data);
}


public function store()
{
    $rules = [
        'hadm_id' => 'required|integer',
        'subject_id' => 'required|integer',
        'admittime' => 'required',
        'admission_type' => 'required',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    // Cek ID rawat inap agar tidak duplikat
    $hadmId = $this->request->getPost('hadm_id');

    if ($this->admissionModel->find($hadmId)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'ID Rawat Inap sudah digunakan.');
    }

    // Cek apakah pasien terdaftar
    $patientModel = new PatientModel();
    $subjectId = $this->request->getPost('subject_id');

    if (!$patientModel->find($subjectId)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Pasien tidak ditemukan.');
    }

    $this->admissionModel->insert([
        'hadm_id' => $hadmId,
        'subject_id' => $subjectId,
        'admittime' => str_replace('T', ' ', $this->request->getPost('admittime')),
        'dischtime' => $this->request->getPost('dischtime')
            ? str_replace('T', ' ', $this->request->getPost('dischtime'))
            : null,
        'admission_type' => $this->request->getPost('admission_type'),
        'admission_location' => $this->request->getPost('admission_location') ?: null,
        'discharge_location' => $this->request->getPost('discharge_location') ?: null,
    ], false);

    return redirect()->to('/admissions')
        ->with('success', 'Data rawat inap berhasil ditambahkan.');
}


public function edit($id)
{
    $admission = $this->admissionModel->find($id);

    if (!$admission) {
        return redirect()->to('/admissions')
            ->with('error', 'Data rawat inap tidak ditemukan.');
    }

    $patientModel = new PatientModel();

    $data = [
        'title' => 'Edit Rawat Inap',
        'pageHeading' => 'Edit Rawat Inap',
        'activeMenu' => 'admissions',
        'admission' => $admission,
        'patients' => $patientModel
            ->orderBy('subject_id', 'ASC')
            ->findAll(),
    ];

    return view('admissions/edit', $data);
}


public function update($id)
{
    $admission = $this->admissionModel->find($id);

    if (!$admission) {
        return redirect()->to('/admissions')
            ->with('error', 'Data rawat inap tidak ditemukan.');
    }

    $rules = [
        'subject_id' => 'required|integer',
        'admittime' => 'required',
        'admission_type' => 'required',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $patientModel = new PatientModel();
    $subjectId = $this->request->getPost('subject_id');

    if (!$patientModel->find($subjectId)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Pasien tidak ditemukan.');
    }

    $admittime = str_replace(
        'T',
        ' ',
        $this->request->getPost('admittime')
    );

    $dischtimeInput = $this->request->getPost('dischtime');

    $dischtime = $dischtimeInput
        ? str_replace('T', ' ', $dischtimeInput)
        : null;

    if ($dischtime && strtotime($dischtime) < strtotime($admittime)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Waktu keluar tidak boleh lebih awal dari waktu masuk.');
    }

    $this->admissionModel->update($id, [
        'subject_id' => $subjectId,
        'admittime' => $admittime,
        'dischtime' => $dischtime,
        'admission_type' => $this->request->getPost('admission_type'),
        'admission_location' => $this->request->getPost('admission_location') ?: null,
        'discharge_location' => $this->request->getPost('discharge_location') ?: null,
    ]);

    return redirect()->to('/admissions')
        ->with('success', 'Data rawat inap berhasil diperbarui.');
}

public function delete($id)
{
    $admission = $this->admissionModel->find($id);

    if (!$admission) {
        return redirect()->to('/admissions')
            ->with('error', 'Data rawat inap tidak ditemukan.');
    }

    $this->admissionModel->delete($id);

    return redirect()->to('/admissions')
        ->with('success', 'Data rawat inap berhasil dihapus.');
}
}
