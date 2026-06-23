<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eWarung - Belanja Mudah & Cepat</title>
    <!-- Hubungkan ke Bootstrap 4.6 (Bawaan project Abang) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome untuk ikon-ikon keren -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .hero-section { background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 60px 0; }
        .card-product { border: none; border-radius: 12px; transition: transform 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-product:hover { transform: translateY(-5px); }
        .category-icon { width: 60px; height: 60px; background-color: white; color: #28a745; display: flex; align-items: center; justify-content: center; border-radius: 50%; margin: 0 auto 10px; font-size: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <!-- 1. NAVBAR (NAVIGASI ATAS) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-success" href="#">eWarung</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="form-inline mx-auto my-2 my-lg-0 w-50">
                    <input class="form-control w-100 rounded-pill" type="search" placeholder="Cari madu, air mineral, dll..." aria-label="Search">
                </form>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item mr-3">
                        <a class="nav-link position-relative" href="#">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="badge badge-danger position-absolute" style="top: 0; right: 0;">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-success rounded-pill px-4" href="#">Masuk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION (BANNER UTAMA) -->
    <header class="hero-section text-center text-md-left">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h1 class="display-4 font-weight-bold">Segar & Alami untuk Keluarga Anda</h1>
                    <p class="lead">Dapatkan produk kesehatan, madu murni, hingga kebutuhan harian terlengkap langsung di depan pintu rumah Anda.</p>
                    <a href="#katalog" class="btn btn-light text-success btn-lg font-weight-bold rounded-pill shadow">Belanja Sekarang</a>
                </div>
                <div class="col-md-6 text-center">
                    <!-- Sementara pakai gambar placeholder, nanti tinggal Abang ganti foto produk unggulan -->
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80" class="img-fluid rounded shadow-lg d-none d-md-block" alt="eWarung Fresh" style="max-height: 300px; object-fit: cover;">
                </div>
            </div>
        </div>
    </header>

    <!-- 3. KATEGORI PRODUK -->
    <section class="container my-5 text-center">
        <h4 class="font-weight-bold text-secondary mb-4">Kategori Pilihan</h4>
        <div class="row">
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-prescription-bottle shadow-sm"></i></div>
                    <h6>Madu Murni</h6>
                </a>
            </div>
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-tint"></i></div>
                    <h6>Air Mineral</h6>
                </a>
            </div>
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-apple-alt"></i></div>
                    <h6>Kesehatan</h6>
                </a>
            </div>
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-box"></i></div>
                    <h6>Paket Hemat</h6>
                </a>
            </div>
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-percent"></i></div>
                    <h6>Promo</h6>
                </a>
            </div>
            <div class="col-4 col-md-2 mb-3">
                <a href="#" class="text-decoration-none text-dark">
                    <div class="category-icon"><i class="fas fa-ellipsis-h"></i></div>
                    <h6>Lainnya</h6>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. KATALOG PRODUK (GRID 3-KOLOM DI PC, 2-KOLOM DI HP) 
<!-- ========================================== -->
<!-- 4. KATALOG PRODUK (GANTI TOTAL BAGIAN INI) -->
<!-- ========================================== -->
<div class="row">
    <?php if(!empty($produk) && is_array($produk)): ?>
        <?php foreach($produk as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-lg overflow-hidden">
                    
                    <!-- LOGIKA GAMBAR PRODUK (Kondisi 1, 2, dan 3) -->
                    <?php 
                        // 1 & 2. Cek apakah di database ada teks nama fotonya
                        if (!empty($p['foto'])) {
                            // Ambil dari folder public/uploads/ di proyek web pembeli
                            $foto_utama = base_url('uploads/' . $p['foto']);
                        } else {
                            $foto_utama = base_url('uploads/no-image.jpg');
                        }
                        
                        // 3. Cadangan jika nama file ada di database, tapi fisiknya tidak sinkron/tidak ada di folder
                        $foto_default = base_url('uploads/no-image.jpg');
                    ?>

                    <!-- Wadah Gambar Produk Pembeli -->
                    <div style="width: 100%; height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <img src="<?= $foto_utama ?>" 
                             onerror="this.onerror=null; this.src='<?= $foto_default ?>';" 
                             class="w-100 h-100" 
                             style="object-fit: cover;" 
                             alt="<?= esc($p['nama_produk']) ?>">
                    </div>
                    
                    <!-- Detail Informasi Produk -->
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <span class="badge badge-light text-muted mb-1" style="font-size: 10px;">SKU: <?= esc($p['sku']) ?></span>
                            <h6 class="card-title text-dark font-weight-bold mb-1 text-truncate" title="<?= esc($p['nama_produk']) ?>"><?= esc($p['nama_produk']) ?></h6>
                            <p class="text-muted small mb-2 text-truncate"><?= esc($p['deskripsi']) ?></p>
                            <p class="small mb-2">
                                Stok: <span class="badge <?= ($p['stok'] > 0) ? 'badge-success' : 'badge-danger' ?>"><?= esc($p['stok']) ?></span>
                            </p>
                        </div>
                        <div>
                            <h5 class="text-success font-weight-bold mb-3">Rp <?= number_format($p['harga'], 0, ',', '.') ?></h5>
                            <button class="btn btn-success btn-block rounded-pill btn-sm font-weight-bold" <?= ($p['stok'] == 0) ? 'disabled' : '' ?>>
                                <i class="fas fa-plus mr-1"></i> Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center my-5">
            <p class="text-muted">Belum ada produk yang tersedia saat ini.</p>
        </div>
    <?php endif; ?>
</div>

    <!-- 5. FOOTER -->
    <footer class="bg-dark text-white pt-4 pb-2 mt-5">
        <div class="container text-center text-md-left">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h5 class="text-success font-weight-bold">eWarung</h5>
                    <p class="small text-muted">Platform e-commerce lokal terpercaya untuk memenuhi kebutuhan sehat harian Anda dengan mudah.</p>
                </div>
                <div class="col-md-6 text-md-right mb-3">
                    <h6>Hubungi Kami</h6>
                    <a href="#" class="text-white mr-3"><i class="fab fa-whatsapp fa-lg text-success"></i></a>
                    <a href="#" class="text-white"><i class="fas fa-envelope fa-lg"></i></a>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center">
                <p class="small text-muted">&copy; 2026 eWarung. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
