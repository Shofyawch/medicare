<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

/**
 * PATCH /api/prescriptions/{id}/status
 * Dipanggil Klinik Farmasi untuk memberi tahu status resep
 * (diproses / siap_diambil / diserahkan / ditolak).
 */
class Prescriptions extends BaseController
{
    use ResponseTrait;

    private const STATUS = ['diproses', 'siap_diambil', 'diserahkan', 'ditolak'];

    public function status(int $id)
    {
        $in     = $this->request->getJSON(true) ?? [];
        $status = $in['status'] ?? null;

        if (! in_array($status, self::STATUS, true)) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'status harus salah satu dari: ' . implode(', ', self::STATUS),
            ], 422);
        }

        $db  = db_connect();
        $ada = $db->table('prescriptions')->where('prescription_id', $id)->countAllResults();
        if (! $ada) {
            return $this->respond(['status' => 'error', 'message' => "Resep RS #$id tidak ditemukan"], 404);
        }

        $update = ['status_farmasi' => $status, 'catatan_farmasi' => $in['catatan'] ?? null];
        if (! empty($in['no_resep'])) {
            $update['farmasi_no_resep'] = $in['no_resep'];
        }
        $db->table('prescriptions')->where('prescription_id', $id)->update($update);

        return $this->respond([
            'status'  => 'ok',
            'message' => 'Status resep RS diperbarui',
            'data'    => ['prescription_id' => $id, 'status_farmasi' => $status],
        ]);
    }
}
