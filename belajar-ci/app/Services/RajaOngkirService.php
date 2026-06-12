<?php

namespace App\Services;

class RajaOngkirService
{
    protected $key = 'fwYRNYnxd2fdc088b90f572329AYPQlC';
    protected $client;

    public function __construct()
    {
        $this->client = \Config\Services::curlrequest();
    }

    public function getDestination($search)
    {
        try {
            $response = $this->client->request('GET', 'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination', [
                'headers' => [
                    'Accept' => 'application/json',
                    'key'    => $this->key
                ],
                'query' => [
                    'search' => $search,
                    'limit'  => 50
                ],
                'verify' => false,
                'http_errors' => false
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['data' => []];
        }
    }

    public function getCost($origin, $destination, $weight, $courier)
    {
        try {
            $response = $this->client->request('POST', 'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'headers' => [
                    'Accept' => 'application/json',
                    'key'    => $this->key
                ],
                'form_params' => [
                    'origin'      => $origin,
                    'destination' => $destination,
                    'weight'      => $weight,
                    'courier'     => $courier
                ],
                'verify' => false,
                'http_errors' => false
            ]);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return ['data' => []];
        }
    }
}
