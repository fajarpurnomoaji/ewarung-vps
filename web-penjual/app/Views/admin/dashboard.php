<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - eWarung</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand font-weight-bold text-success" href="#">eWarung <span class="text-white">Admin</span></a>
            <span class="navbar-text text-white-50 ml-auto">Panel Penjual</span>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold text-secondary">Manajemen Stok Produk</h2>
            <button class="btn btn-success rounded-pill px-4" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus mr-2"></i> Tambah Produk
            </button>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-lg">
            <div class="table-responsive p-3">
                <table class="table table-hover align-middle">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Kode</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($produk)) : foreach ($produk as $p) : ?>
                            <tr>
                                <td><?= $p['id']; ?></td>
                                <td><span class="badge badge-secondary"><?= esc($p['kode_produk']); ?></span></td>
                                <td><code><?= esc($p['sku']); ?></code></td>
                                <td class="font-weight-bold"><?= esc($p['nama_produk']); ?></td>
                                <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge <?= ($p['stok'] > 5) ? 'badge-info' : 'badge-danger'; ?>">
                                        <?= $p['stok']; ?> Pcs
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm rounded-circle text-white btn-edit" 
                                            data-id="<?= $p['id']; ?>"
                                            data-kode="<?= esc($p['kode_produk']); ?>"
                                            data-sku="<?= esc($p['sku']); ?>"
                                            data-nama="<?= esc($p['nama_produk']); ?>"
                                            data-harga="<?= $p['harga']; ?>"
                                            data-stok="<?= $p['stok']; ?>"
                                            data-deskripsi="<?= esc($p['deskripsi']); ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('dashboard/delete/' . $p['id']); ?>" 
                                       class="btn btn-danger btn-sm rounded-circle" 
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; else : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted my-3">Belum ada data produk.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Produk Baru</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form action="<?= base_url('dashboard/save'); ?>" method="POST">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Kode Produk</label>
                                <input type="text" name="kode_produk" class="form-control" placeholder="Contoh: PRD005" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>SKU</label>
                                <input type="text" name="sku" class="form-control" placeholder="Contoh: MD-ASLI" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label>Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" required>
                            </div>
                            <div class="form-group col-md-5">
                                <label>Stok Awal</label>
                                <input type="number" name="stok" class="form-control" default="0" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title font-weight-bold">Ubah Data Produk</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form id="formEditAction" method="POST">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Kode Produk</label>
                                <input type="text" name="kode_produk" id="edit_kode" class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>SKU</label>
                                <input type="text" name="sku" id="edit_sku" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama_produk" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-7">
                                <label>Harga (Rp)</label>
                                <input type="number" name="harga" id="edit_harga" class="form-control" required>
                            </div>
                            <div class="form-group col-md-5">
                                <label>Stok</label>
                                <input type="number" name="stok" id="edit_stok" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('.btn-edit').on('click', function() {
            // Ambil data dari atribut tombol yang diklik
            const id = $(this).data('id');
            const kode = $(this).data('kode');
            const sku = $(this).data('sku');
            const nama = $(this).data('nama');
            const harga = $(this).data('harga');
            const stok = $(this).data('stok');
            const deskripsi = $(this).data('deskripsi');
            
            // Masukkan data ke dalam form modal edit
            $('#edit_kode').val(kode);
            $('#edit_sku').val(sku);
            $('#edit_nama').val(nama);
            $('#edit_harga').val(harga);
            $('#edit_stok').val(stok);
            $('#edit_deskripsi').val(deskripsi);
            
            // Atur URL action form agar menembak ke ID yang tepat
            $('#formEditAction').attr('action', '<?= base_url('dashboard/update'); ?>/' + id);
            
            // Tampilkan modal edit
            $('#modalEdit').modal('show');
        });
    </script>
</body>
</html>
