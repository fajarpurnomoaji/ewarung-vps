<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dashboard Penjual</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg rounded-lg">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="font-weight-bold text-center text-success mb-2">eWarung Admin</h3>
                        <p class="text-muted text-center small mb-4">Silakan masuk untuk mengelola toko Anda</p>

                        <?php if (session()->getFlashdata('error')) : ?>
                            <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                                <?= session()->getFlashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('auth/loginProcess'); ?>" method="post">
                            <?= csrf_field(); ?>
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-secondary">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                            </div>
                            <div class="form-group mb-4">
                                <label class="small font-weight-bold text-secondary">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block rounded-pill font-weight-bold shadow-sm">
                                Masuk ke Dashboard
                            </button>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted small mt-4">&copy; 2026 eWarung Penjual.</p>
            </div>
        </div>
    </div>

</body>
</html>
