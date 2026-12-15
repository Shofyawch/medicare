<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

/**
 * GET /api/pasien/{nik}
 * Dipanggil Klinik Farmasi untuk mengambil data pasien berdasarkan NIK.
 */
class Pasien extends BaseController
{
    use ResponseTrait;

    public function show(string $nik)
    {
        if (! preg_match('/^\d{16}$/', $nik)) {
            return $this->respond(['status' => 'error', 'message' => 'NIK harus 16 digit angka'], 422);
        }

        $p = db_connect()->table('patients')
            ->select('subject_id, nik, gender, anchor_age, anchor_year, dod')
            ->where('nik', $nik)
            ->get()->getRowArray();

        if ($p === null) {
            return $this->respond(['status' => 'error', 'message' => 'Pasien dengan NIK itu tidak ada di RS'], 404);
        }

        $p['subject_id'] = (int) $p['subject_id'];
        $p['anchor_age'] = $p['anchor_age'] === null ? null : (int) $p['anchor_age'];

        return $this->respond(['status' => 'ok', 'data' => $p]);
    }
}
