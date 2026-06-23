<?php

namespace App\Controllers;

// Panggil Model yang baru kita buat tadi
use App\Models\ProdukModel;

class Home extends BaseController
{
    public function index(): string
    {
        $model = new ProdukModel();
        
        // Ambil semua data produk dari database
        $data['produk'] = $model->findAll(); 

        // Kirim variabel $data ke dalam view pembeli/home
        return view('pembeli/home', $data);
    }
}
