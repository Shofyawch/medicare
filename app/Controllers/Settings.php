<?php

namespace App\Controllers;

use Config\Farmasi;

class Settings extends BaseController
{
    public function index()
    {
        $farmasi = config(Farmasi::class);
        $db = db_connect();

        $clients = [];
        $dbConnected = false;
        try {
            $db->initialize();
            $dbConnected = true;
            $clients = $db->table('api_client')
                ->select('client_id, nama_sistem, aktif')
                ->orderBy('client_id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            log_message('error', 'Settings::index error: ' . $e->getMessage());
        }

        $apiKey = (string) $farmasi->apiKey;
        $maskedKey = strlen($apiKey) > 8
            ? substr($apiKey, 0, 4) . str_repeat('•', max(4, strlen($apiKey) - 8)) . substr($apiKey, -4)
            : ($apiKey !== '' ? '••••••••' : 'Belum diatur');

        return view('settings/index', [
            'title'       => 'Pengaturan',
            'pageHeading' => 'Pengaturan Sistem',
            'activeMenu'  => 'settings',
            'farmasi'     => $farmasi,
            'maskedKey'   => $maskedKey,
            'clients'     => $clients,
            'dbConnected' => $dbConnected,
        ]);
    }
}
