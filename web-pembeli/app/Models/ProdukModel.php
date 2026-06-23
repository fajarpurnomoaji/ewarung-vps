<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id';
    
    // Sesuaikan dengan kolom asli database Abang saat ini
    protected $allowedFields = ['kode_produk', 'sku', 'nama_produk', 'harga', 'stok', 'deskripsi', 'foto'];
}
