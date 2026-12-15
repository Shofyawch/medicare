<?php

namespace App\Controllers;

use App\Models\PatientModel;

class Patients extends BaseController
{
    protected $patientModel;

    public function __construct()
    {
        $this->patientModel = new PatientModel();
    }

    // Menampilkan daftar pasien
    public function index()
    {
        $data = [
            'title'       => 'Data Pasien',
            'pageHeading' => 'Data Pasien',
            'activeMenu'  => 'patients',

            'patients' => $this->patientModel
                ->orderBy('subject_id', 'DESC')
                ->paginate(10),

            'pager' => $this->patientModel->pager,
        ];

        return view('patients/index', $data);
    }

    // Menampilkan formulir tambah pasien
    public function create()
    {
        $data = [
            'title'       => 'Tambah Pasien',
            'pageHeading' => 'Tambah Pasien',
            'activeMenu'  => 'patients',
        ];

        return view('patients/create', $data);
    }

    // Menampilkan detail pasien
    public function show($id)
    {
        $patient = $this->patientModel->find($id);

        if (!$patient) {
            return redirect()->to('/patients')
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        $db = db_connect();

        $admissions = $db->table('admissions')
            ->where('subject_id', $id)
            ->orderBy('admittime', 'DESC')
            ->get()
            ->getResultArray();

        $diagnoses = $db->table('diagnoses_icd d')
            ->select('d.*, ref.long_title')
            ->join('d_icd_diagnoses ref', 'ref.icd_code = d.icd_code AND ref.icd_version = d.icd_version', 'left')
            ->where('d.subject_id', $id)
            ->orderBy('d.hadm_id', 'DESC')
            ->orderBy('d.seq_num', 'ASC')
            ->limit(20)
            ->get()
            ->getResultArray();

        $prescriptions = $db->table('prescriptions')
            ->where('subject_id', $id)
            ->orderBy('prescription_id', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title'         => 'Detail Pasien',
            'pageHeading'   => 'Detail Pasien #' . $patient['subject_id'],
            'activeMenu'    => 'patients',
            'patient'       => $patient,
            'admissions'    => $admissions,
            'diagnoses'     => $diagnoses,
            'prescriptions' => $prescriptions,
        ];

        return view('patients/show', $data);
    }

    // Menampilkan formulir edit pasien
public function edit($id)
{
    $patient = $this->patientModel->find($id);

    if (!$patient) {
        return redirect()->to('/patients')
            ->with('error', 'Data pasien tidak ditemukan.');
    }

    $data = [
        'title'       => 'Edit Pasien',
        'pageHeading' => 'Edit Pasien',
        'activeMenu'  => 'patients',
        'patient'     => $patient,
    ];

    return view('patients/edit', $data);
}

// Memperbarui data pasien
public function update($id)
{
    $patient = $this->patientModel->find($id);

    if (!$patient) {
        return redirect()->to('/patients')
            ->with('error', 'Data pasien tidak ditemukan.');
    }

    $rules = [
        'nik' => [
            'rules'  => 'required|regex_match[/^[0-9]{16}$/]',
            'errors' => [
                'required'    => 'NIK wajib diisi.',
                'regex_match' => 'NIK harus terdiri dari tepat 16 digit angka.',
            ],
        ],
        'gender' => 'required|in_list[F,M]',
        'anchor_age' => 'required|integer|greater_than_equal_to[0]',
        'anchor_year' => 'permit_empty|integer',
        'anchor_year_group' => 'permit_empty',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $this->patientModel->update($id, [
        'nik'               => $this->request->getPost('nik'),
        'gender'            => $this->request->getPost('gender'),
        'anchor_age'        => $this->request->getPost('anchor_age'),
        'anchor_year'       => $this->request->getPost('anchor_year') ?: null,
        'anchor_year_group' => $this->request->getPost('anchor_year_group'),
    ]);

    return redirect()->to('/patients')
        ->with('success', 'Data pasien berhasil diperbarui.');
}

    // Menyimpan data pasien
    public function store()
    {
        $rules = [
            'subject_id' => [
                'rules'  => 'required|integer|is_unique[patients.subject_id]',
                'errors' => [
                    'required'  => 'ID pasien wajib diisi.',
                    'integer'   => 'ID pasien harus berupa angka.',
                    'is_unique' => 'ID pasien sudah digunakan.',
                ],
            ],

            'gender' => [
                'rules'  => 'required|in_list[F,M]',
                'errors' => [
                    'required' => 'Jenis kelamin wajib dipilih.',
                    'in_list'  => 'Jenis kelamin tidak valid.',
                ],
            ],

            'anchor_age' => [
                'rules'  => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'Usia wajib diisi.',
                    'integer'  => 'Usia harus berupa angka.',
                ],
            ],

            'anchor_year' => 'permit_empty|integer',
            'nik' => [
            'rules'  => 'required|regex_match[/^[0-9]{16}$/]',
            'errors' => [
                'required'    => 'NIK wajib diisi.',
                'regex_match' => 'NIK harus terdiri dari tepat 16 digit angka.',
            ],
        ],
            'anchor_year_group' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->patientModel->insert([
            'subject_id'        => $this->request->getPost('subject_id'),
            'nik'               => $this->request->getPost('nik'),
            'gender'            => $this->request->getPost('gender'),
            'anchor_age'        => $this->request->getPost('anchor_age'),
            'anchor_year'       => $this->request->getPost('anchor_year') ?: null,
            'anchor_year_group' => $this->request->getPost('anchor_year_group'),
        ], false);

        return redirect()->to('/patients')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function delete($id)
{
    $patient = $this->patientModel->find($id);

    if (!$patient) {
        return redirect()->to('/patients')
            ->with('error', 'Data pasien tidak ditemukan.');
    }

    $this->patientModel->delete($id);

    return redirect()->to('/patients')
        ->with('success', 'Data pasien berhasil dihapus.');
}
}
