<?php

namespace App\Controllers;

/**
 * Halaman bukti pertukaran data RS <-> Klinik Farmasi.
 */
class LogIntegrasiRs extends BaseController
{
    public function index()
    {
        $arah    = $this->request->getGet('arah');
        $builder = db_connect()->table('log_integrasi l')
            ->select('l.*, c.nama_sistem')
            ->join('api_client c', 'c.client_id = l.client_id', 'left')
            ->orderBy('l.waktu', 'DESC')->limit(200);
        if (in_array($arah, ['masuk', 'keluar'], true)) {
            $builder->where('l.arah', $arah);
        }

        return view('integrasi/log_index', [
            'title'       => 'Log Integrasi',
            'pageHeading' => 'Log Integrasi API',
            'activeMenu'  => 'log-integrasi',
            'daftar'      => $builder->get()->getResultArray(),
            'arah'        => $arah,
        ]);
    }
}
