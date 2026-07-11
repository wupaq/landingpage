<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Quote extends BaseController
{
    private const API_BASE_URL = 'https://envios.wupaq.com/api/public/';

    public function quote(): ResponseInterface
    {
        $from = preg_replace('/\D/', '', (string) $this->request->getPost('from'));
        $to = preg_replace('/\D/', '', (string) $this->request->getPost('to'));
        $weight = (float) $this->request->getPost('weight');

        if (strlen($from) !== 5 || strlen($to) !== 5 || $weight <= 0 || $weight > 100) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'error' => true,
                    'message' => 'Completa codigos postales validos y un peso entre 0.1kg y 100kg.',
                ]);
        }

        try {
            $client = service('curlrequest', [
                'baseURI' => self::API_BASE_URL,
                'timeout' => 20,
                'http_errors' => false,
            ]);

            $apiResponse = $client->post('quote', [
                'form_params' => [
                    'from' => $from,
                    'to' => $to,
                    'weight' => (int) ceil($weight),
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $body = (string) $apiResponse->getBody();
            $decoded = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->response
                    ->setStatusCode(502)
                    ->setJSON([
                        'error' => true,
                        'message' => 'La API de cotizacion no respondio con JSON valido.',
                    ]);
            }

            return $this->response
                ->setStatusCode($apiResponse->getStatusCode())
                ->setJSON($decoded);
        } catch (Throwable $exception) {
            log_message('error', 'Quote API error: {message}', ['message' => $exception->getMessage()]);

            return $this->response
                ->setStatusCode(502)
                ->setJSON([
                    'error' => true,
                    'message' => 'No fue posible comunicarse con la API de cotizacion.',
                ]);
        }
    }
}
