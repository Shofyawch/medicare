<?php

namespace App\Filters;

use App\Libraries\LogIntegrasi;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Melindungi semua endpoint /api/* milik RS:
 *  - before(): cek header X-API-KEY terhadap tabel api_client
 *  - after():  catat request & response ke log_integrasi (arah = masuk)
 */
class ApiKeyFilter implements FilterInterface
{
    private static ?int $clientId = null;

    public function before(RequestInterface $request, $arguments = null)
    {
        $key = $request->getHeaderLine('X-API-KEY');

        $client = $key === '' ? null : db_connect()->table('api_client')
            ->where('api_key', $key)->where('aktif', true)
            ->get()->getRowArray();

        if ($client === null) {
            $body = ['status' => 'error', 'message' => 'API key tidak valid atau tidak dikirim (header X-API-KEY)'];
            LogIntegrasi::catat(null, 'masuk', $request->getMethod(), self::endpoint($request), $request->getBody(), 401, $body);

            return service('response')->setStatusCode(401)->setJSON($body);
        }

        self::$clientId = (int) $client['client_id'];
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if (self::$clientId !== null) {
            LogIntegrasi::catat(self::$clientId, 'masuk', $request->getMethod(), self::endpoint($request),
                $request->getBody(), $response->getStatusCode(), $response->getBody());
        }
    }

    private static function endpoint(RequestInterface $request): string
    {
        $query = $request->getUri()->getQuery();
        return '/' . ltrim($request->getPath(), '/') . ($query !== '' ? '?' . $query : '');
    }
}
