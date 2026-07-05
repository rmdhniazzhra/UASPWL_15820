<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Checkout extends BaseController
{
    protected $helpers = ['form', 'number', 'url'];

    public function index()
    {
        helper('TransaksiHelper');
        if (!function_exists('hitung_biaya_admin')) {
            include_once APPPATH . 'Helpers/TransaksiHelper.php';
        }

        $cart = \Config\Services::cart();
        $total_harga = $cart->total();
        
        $kupon_code = '';
        $diskon_kupon = hitung_diskon_kupon($total_harga, $kupon_code);
        $biaya_admin = hitung_biaya_admin($total_harga);
        $cashback = hitung_cashback($total_harga);

        $data['items'] = $cart->contents();
        $data['total'] = $total_harga;
        
        $data['kupon_code'] = $kupon_code;
        $data['diskon_kupon'] = $diskon_kupon;
        $data['biaya_admin'] = $biaya_admin;
        $data['cashback'] = $cashback;
        $data['grand_total'] = ($total_harga - $diskon_kupon) + $biaya_admin;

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
        helper('TransaksiHelper');
        if (!function_exists('hitung_biaya_admin')) {
            include_once APPPATH . 'Helpers/TransaksiHelper.php';
        }
        $cart = \Config\Services::cart();
        
        if (empty($cart->contents())) {
            return redirect()->to(base_url('/'))->with('error', 'Keranjang kosong.');
        }

        $total_harga = $cart->total();
        $kupon_code = $this->request->getPost('kupon_code') ?? '';
        $diskon_kupon = hitung_diskon_kupon($total_harga, $kupon_code);
        $biaya_admin = hitung_biaya_admin($total_harga);
        $cashback = hitung_cashback($total_harga);
        $ongkir = $this->request->getPost('ongkir') ?? 0;

        $db = \Config\Database::connect();
        $db->transStart();

        $dataTransaksi = [
            'username'     => $this->request->getPost('nama') ?? $this->request->getPost('username') ?? session()->get('username'),
            'total_harga'  => ($total_harga - $diskon_kupon) + $biaya_admin + $ongkir,
            'alamat'       => $this->request->getPost('alamat'),
            'ongkir'       => $ongkir,
            'diskon'       => $diskon_kupon, // Backward compatibility
            'biaya_admin'  => $biaya_admin,
            'kupon_code'   => $kupon_code,
            'diskon_kupon' => $diskon_kupon,
            'cashback'     => $cashback,
            'status'       => 0,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];

        $db->table('transaction')->insert($dataTransaksi);
        $transactionId = $db->getInsertID();

        // Save transaction details
        $detailBuilder = $db->table('transaction_detail');
        foreach ($cart->contents() as $item) {
            $detailBuilder->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => $item['qty'] * $item['price']
            ]);
        }

        $db->transComplete();
        $cart->destroy();

        session()->setFlashData('success', 'Pesanan berhasil dibuat!');
        return redirect()->to(base_url('history'));
    }
}