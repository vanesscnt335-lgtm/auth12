
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard - Pink Auth 12</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-pink">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= site_url('dashboard') ?>">
            ♡ Pink Auth 12
        </a>

        <div class="ms-auto">
            <?= form_open('logout', array(
                'id' => 'logout-form',
                'class' => 'm-0'
            )) ?>

                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>

            <?= form_close() ?>
        </div>

    </div>
</nav>

<div class="container dashboard-container">

    <div class="welcome-card">

        <div class="welcome-icon">♡</div>

        <h2>
            Selamat Datang, <?= html_escape($nama) ?>!
        </h2>

        <p>
            Kamu berhasil login ke aplikasi Pink Auth 12.
        </p>

    </div>

    <div class="row g-4 mt-3">

        <div class="col-md-6">

            <div class="dashboard-card">

                <div class="card-icon">👤</div>

                <h5>Nama Pengguna</h5>

                <p><?= html_escape($nama) ?></p>

            </div>

        </div>

        <div class="col-md-6">

            <div class="dashboard-card">

                <div class="card-icon">✉</div>

                <h5>Email Pengguna</h5>

                <p><?= html_escape($email) ?></p>

            </div>

        </div>

    </div>

    <div class="text-center mt-4">
        <p class="text-muted">
            Terima kasih telah menggunakan Pink Auth 12 ♡
        </p>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>

</body>
</html>
