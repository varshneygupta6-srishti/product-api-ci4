<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * ApiAuth Filter
 *
 * Secures API endpoints using API Key authentication.
 *
 * How it works:
 * - Reads API key from request header (X-API-KEY)
 * - Compares it with environment variable (APP_API_KEY)
 * - Rejects request if invalid or missing
 *
 * Security Features:
 * - Prevents unauthorized API access
 * - Uses hash_equals for timing-attack safe comparison
 */
class ApiAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $apiKey = $request->getHeaderLine('X-API-KEY');
        $validKey = env('APP_API_KEY');

        //  safety check: config missing
        if (empty($validKey)) {
            log_message('error', 'APP_API_KEY is missing in .env');

            return service('response')
                ->setStatusCode(500)
                ->setJSON([
                    'status' => false,
                    'message' => 'Server misconfiguration'
                ]);
        }

        //  secure authentication check
        if (empty($apiKey) || !hash_equals($validKey, $apiKey)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'Unauthorized'
                ]);
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Security headers
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'DENY');
        $response->setHeader('X-XSS-Protection', '1; mode=block');

        return $response; 
    }
}