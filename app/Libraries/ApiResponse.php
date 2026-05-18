<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class ApiResponse
{
    /**
     * Success response
     */
    public static function success(
        $data = null,
        string $message = 'Success',
        int $code = 200,
        $id = null
    ): ResponseInterface {

        $response = [
            'status'  => true,
            'code'    => $code,
            'message' => $message,
        ];

        if ($id !== null) {
            $response['id'] = $id;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()
            ->setStatusCode($code)
            ->setJSON($response);
    }

    /**
     * Error response
     */
    public static function error(
        string $message = 'Error',
        int $code = 400,
        array $errors = []
    ): ResponseInterface {

        return response()
            ->setStatusCode($code)
            ->setJSON([
                'status'  => false,
                'code'    => $code,
                'message' => $message,
                'errors'  => $errors
            ]);
    }
}