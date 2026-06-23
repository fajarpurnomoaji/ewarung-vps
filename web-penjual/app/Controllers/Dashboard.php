<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Dashboard extends BaseController
{
    protected $produkModel;
    protected $db;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->db = \Config\Database::connect();
    }

    // READ: Menampilkan semua produk di dashboard
    public function index()
    {
        $data['produk'] = $this->produkModel->findAll();
        return view('admin/dashboard', $data);
        $totalProduk = $this->db->table('produk')->countAllResults();
        $totalKategori = $this->db->table('produk')->select('kategori')->groupBy('kategori')->get()->getNumRows();
        $stokHabis = $this->db->table('produk')->where('stok', 0)->countAllResults();

        return view('dashboard/index', $data);
    }

    // CREATE: Proses tambah produk baru
    public function save()
    {
        $this->produkModel->save([
            'kode_produk' => $this->request->getPost('kode_produk'),
            'sku'         => $this->request->getPost('sku'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => 'default.jpg' // Sementara default, nanti bisa dikembangkan untuk upload file
        ]);

        return redirect()->to('/dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    // UPDATE: Proses edit data produk
    public function update($id)
    {
        $this->produkModel->update($id, [
            'kode_produk' => $this->request->getPost('kode_produk'),
            'sku'         => $this->request->getPost('sku'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    // DELETE: Hapus produk
    public function delete($id)
    {
        $this->produkModel->delete($id);
        return redirect()->to('/dashboard')->with('success', 'Produk berhasil dihapus!');
    }
}
