<?php

namespace App\Libraries;

use Config\Farmasi;

/**
 * Client untuk MEMANGGIL API Klinik Farmasi (arah = keluar).
 */
class FarmasiClient
{
    private Farmasi $config;

    public function __construct()
    {
        $this->config = config(Farmasi::class);
    }

    /** GET /obat — katalog obat & stok farmasi */
    public function katalogObat(string $q = ''): array
    {
        return $this->kirim('GET', 'obat' . ($q !== '' ? '?q=' . rawurlencode($q) : ''));
    }

    /** POST /resep — kirim e-resep ke farmasi */
    public function kirimResep(array $resep): array
    {
        return $this->kirim('POST', 'resep', $resep);
    }

    /** GET /resep/{no} — cek status resep di farmasi */
    public function cekResep(string $noResep): array
    {
        return $this->kirim('GET', 'resep/' . rawurlencode($noResep));
    }

    /**
     * @return array{ok: bool, code: int|null, data: mixed, error: string|null}
     */
    private function kirim(string $method, string $path, ?array $body = null): array
    {
        if ($this->config->baseUrl === '') {
            return ['ok' => false, 'code' => null, 'data' => null, 'error' => 'farmasi.baseUrl belum diisi di .env'];
        }

        $url     = rtrim($this->config->baseUrl, '/') . '/' . $path;
        $options = [
            'headers'     => ['X-API-KEY' => $this->config->apiKey, 'Accept' => 'application/json'],
            'timeout'     => $this->config->timeout,
            'http_errors' => false,
            'verify'      => false, // khusus development: lewati cek sertifikat HTTPS (PHP Windows)
        ];
        if ($body !== null) {
            $options['json'] = $body;
        }

        try {
            $res  = service('curlrequest')->request($method, $url, $options);
            $code = $res->getStatusCode();
            $raw  = $res->getBody();
            $data = json_decode($raw, true);

            LogIntegrasi::catat($this->config->clientId, 'keluar', $method, $url, $body, $code, $raw);

            $error = null;
            if ($code >= 300) {
                $error = ($data['message'] ?? 'Farmasi membalas HTTP ' . $code)
                    . (! empty($data['errors']) ? ': ' . implode('; ', $data['errors']) : '');
            }

            return ['ok' => $code >= 200 && $code < 300, 'code' => $code, 'data' => $data, 'error' => $error];
        } catch (\Throwable $e) {
            LogIntegrasi::catat($this->config->clientId, 'keluar', $method, $url, $body, null, ['error' => $e->getMessage()]);

            return ['ok' => false, 'code' => null, 'data' => null, 'error' => 'Tidak bisa menghubungi farmasi: ' . $e->getMessage()];
        }
    }
}
