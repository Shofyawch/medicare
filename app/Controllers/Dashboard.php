<?php

namespace App\Controllers;

use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $recentAdmissions = $db->table('admissions a')
            ->select('a.hadm_id, a.subject_id, a.admittime, a.dischtime, a.admission_type, p.gender, p.anchor_age')
            ->join('patients p', 'p.subject_id = a.subject_id', 'left')
            ->orderBy('a.admittime', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $data = [
            'title'       => 'Dashboard',
            'pageHeading' => 'Dashboard',
            'activeMenu'  => 'dashboard',

            // Statistik database
            'totalPatients'    => $db->table('patients')->countAllResults(),
            'totalAdmissions'  => $db->table('admissions')->countAllResults(),
            'totalDiagnoses'   => $db->table('diagnoses_icd')->countAllResults(),
            'totalLaboratory'  => $db->table('lab_results')->countAllResults(),
            'recentAdmissions' => $recentAdmissions,
        ];

        return view('dashboard/index', $data);
    }
}
