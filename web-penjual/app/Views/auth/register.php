<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penjual - eWarung</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg rounded-lg">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="font-weight-bold text-center text-success mb-2">Daftar Admin</h3>
                        <p class="text-muted text-center small mb-4">Buat akun baru untuk mengelola toko</p>

                        <?php if (session()->getFlashdata('error')) : ?>
                            <div class="alert alert-danger small"><?= session()->getFlashdata('error'); ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('sukses')) : ?>
                            <div class="alert alert-success small"><?= session()->getFlashdata('sukses'); ?></div>
                        <?php endif; ?>

                        <form action="<?= base_url('auth/registerProcess'); ?>" method="post">
                            <?= csrf_field(); ?>
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama lengkap Anda" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-secondary">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Username baru" required>
                            </div>
                            <div class="form-group mb-4">
                                <label class="small font-weight-bold text-secondary">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Password minimal 6 karakter" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block rounded-pill font-weight-bold shadow-sm mb-3">
                                Daftar Akun
                            </button>
                            <a href="<?= base_url('auth'); ?>" class="btn btn-light btn-block rounded-pill btn-sm text-muted">
                                Sudah punya akun? Login
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
