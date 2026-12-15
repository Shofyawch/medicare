<?php

namespace App\Libraries;

/**
 * Mencatat setiap request masuk/keluar ke tabel log_integrasi.
 * Ini bukti bahwa sistem RS & Klinik Farmasi saling bertukar data.
 */
class LogIntegrasi
{
    public static function catat(?int $clientId, string $arah, string $method, string $endpoint, $requestBody, ?int $responseCode, $responseBody): void
    {
        try {
            db_connect()->table('log_integrasi')->insert([
                'client_id'     => $clientId,
                'arah'          => $arah,
                'method'        => strtoupper($method),
                'endpoint'      => mb_substr($endpoint, 0, 255),
                'request_body'  => self::keJson($requestBody),
                'response_code' => $responseCode,
                'response_body' => self::keJson($responseBody),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat log integrasi: ' . $e->getMessage());
        }
    }

    private static function keJson($data): ?string
    {
        if ($data === null || $data === '' || $data === []) {
            return null;
        }
        if (is_string($data)) {
            json_decode($data);
            return json_last_error() === JSON_ERROR_NONE ? $data : json_encode(['raw' => mb_substr($data, 0, 2000)]);
        }
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
