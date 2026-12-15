<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan integrasi dengan sistem Klinik Farmasi.
 * Nilainya diisi dari file .env (farmasi.xxx).
 */
class Farmasi extends BaseConfig
{
    /** Alamat API farmasi, contoh: https://xxxx.trycloudflare.com/api */
    public string $baseUrl = '';

    /** API key yang diberikan farmasi (header X-API-KEY saat RS memanggil farmasi) */
    public string $apiKey = '';

    /** client_id baris "Klinik Farmasi" di tabel api_client RS (untuk log) */
    public int $clientId = 1;

    /** Nama RS yang dikirim ke farmasi sebagai asal_faskes */
    public string $namaRs = 'RS Israel';

    public int $timeout = 10;
}
