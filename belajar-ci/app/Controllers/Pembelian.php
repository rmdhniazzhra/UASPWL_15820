<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PembelianModel;

class Pembelian extends ResourceController
{
    protected $modelName = 'App\Models\PembelianModel';
    protected $format    = 'json';

    // 1. Endpoint GET: Menampilkan Semua Data
    public function index()
    {
        $data = $this->model->findAll();
        
        return $this->respond([
            'status'   => 200,
            'error'    => null,
            'messages' => 'Data semua transaksi berhasil diambil',
            'data'     => $data
        ], 200);
    }

    // 2. Endpoint POST: Menambah Data Baru
    public function create()
    {
        // Mengambil data inputan dari request JSON atau Form-Data
        $data = [
            'username'        => $this->request->getVar('username'),
            'waktu_pembelian' => date('Y-m-d H:i:s'), // Otomatis mengisi waktu sekarang
            'total_bayar'     => $this->request->getVar('total_bayar'),
            'alamat'          => $this->request->getVar('alamat'),
            'status'          => $this->request->getVar('status'),
        ];

        // Validasi inputan sederhana
        if (!$data['username'] || !$data['total_bayar'] || !$data['alamat'] || !$data['status']) {
            return $this->fail('Semua field (username, total_bayar, alamat, status) wajib diisi!', 400);
        }

        // Simpan data ke database
        $this->model->insert($data);

        return $this->respondCreated([
            'status'   => 201,
            'error'    => null,
            'messages' => 'Data transaksi baru berhasil disimpan',
            'data'     => $data
        ]);
    }
}