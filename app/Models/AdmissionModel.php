<?php

namespace App\Models;

use CodeIgniter\Model;

class AdmissionModel extends Model
{
    protected $table = 'admissions';
    protected $primaryKey = 'hadm_id';

    protected $returnType = 'array';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'hadm_id',
        'subject_id',
        'admittime',
        'dischtime',
        'admission_type',
        'admission_location',
        'discharge_location',
    ];
}
