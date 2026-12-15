<?php

namespace App\Models;

use CodeIgniter\Model;

class LabResultModel extends Model
{
    protected $table = 'lab_results';
    protected $primaryKey = 'result_id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'labevent_id',
        'subject_id',
        'hadm_id',
        'specimen_id',
        'itemid',
        'order_provider_id',
        'charttime',
        'storetime',
        'value',
        'valuenum',
        'valueuom',
        'ref_range_lower',
        'ref_range_upper',
        'flag',
        'priority',
        'comments',
    ];
}
