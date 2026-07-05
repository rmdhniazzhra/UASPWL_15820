<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $DBGroup          = 'kuis'; // <-- Tambahkan baris ini
    protected $table            = 'pembelian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['username', 'waktu_pembelian', 'total_bayar', 'alamat', 'status'];
}