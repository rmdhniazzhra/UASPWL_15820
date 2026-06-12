<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Checkout extends BaseController
{
    protected $helpers = ['form', 'number', 'url'];

    public function index()
    {
        $cart = \Config\Services::cart();

        $data['items'] = $cart->contents();
        $data['total'] = $cart->total();

        return view('checkout', $data);
    }

    public function destinations()
    {
        $search = $this->request->getVar('search') ?? $this->request->getVar('q');

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->request('GET', 'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination', [
                'headers' => [
                    'Accept' => 'application/json',
                    'key'    => 'fwYRNYnxd2fdc088b90f572329AYPQlC'
                ],
                'query' => [
                    'search' => $search,
                    'limit'  => 50
                ],
                'verify' => false,
                'http_errors' => false
            ]);

            $body = json_decode($response->getBody(), true);
            if (isset($body['data'])) {
                $results = [];
                foreach ($body['data'] as $item) {
                    $results[] = [
                        'id' => $item['id'],
                        'text' => $item['label']
                    ];
                }
                return $this->response->setJSON([
                    'results' => $results,
                    'data' => $body['data']
                ]);
            }

            return $this->response
                        ->setStatusCode($response->getStatusCode())
                        ->setContentType('application/json')
                        ->setBody($response->getBody());
        } catch (\Exception $e) {
            return $this->response
                        ->setStatusCode(500)
                        ->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function calculateCost()
    {
        $destination = $this->request->getPost('destination');

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->request('POST', 'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'headers' => [
                    'Accept' => 'application/json',
                    'key'    => 'fwYRNYnxd2fdc088b90f572329AYPQlC'
                ],
                'form_params' => [
                    'origin'      => '64999',
                    'destination' => $destination,
                    'weight'      => 1000,
                    'courier'     => 'jne'
                ],
                'verify' => false,
                'http_errors' => false
            ]);

            return $this->response
                        ->setStatusCode($response->getStatusCode())
                        ->setContentType('application/json')
                        ->setBody($response->getBody());
        } catch (\Exception $e) {
            return $this->response
                        ->setStatusCode(500)
                        ->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function proses()
    {
        $cart = \Config\Services::cart();
        $cart->destroy();

        session()->setFlashData('success', 'Pesanan berhasil dibuat!');
        return redirect()->to(base_url('/'));
    }
}