<?php

namespace App\Models;

use CodeIgniter\Model;

class PatientModel extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'subject_id';

    protected $returnType = 'array';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'subject_id',
        'gender',
        'anchor_age',
        'anchor_year',
        'anchor_year_group',
        'dod',
        'nik',
    ];
}