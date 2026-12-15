<?php

namespace App\Models;

use CodeIgniter\Model;

class DiagnosisIcdModel extends Model
{
    protected $table = 'diagnoses_icd';
    protected $primaryKey = 'hadm_id';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'subject_id',
        'hadm_id',
        'seq_num',
        'icd_code',
        'icd_version',
    ];

    public function findComposite(int $hadmId, int $seqNum): ?array
    {
        $row = $this->where('hadm_id', $hadmId)
            ->where('seq_num', $seqNum)
            ->first();

        return $row ?: null;
    }

    public function updateComposite(int $hadmId, int $seqNum, array $data): bool
    {
        return (bool) $this->db->table($this->table)
            ->where('hadm_id', $hadmId)
            ->where('seq_num', $seqNum)
            ->update($data);
    }

    public function deleteComposite(int $hadmId, int $seqNum): bool
    {
        return (bool) $this->db->table($this->table)
            ->where('hadm_id', $hadmId)
            ->where('seq_num', $seqNum)
            ->delete();
    }
}
