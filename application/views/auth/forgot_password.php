
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password - Pink Auth 12</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="logo">♡</div>

        <h3>Forgot Password?</h3>

        <p class="subtitle">
            Masukkan email untuk membuat tautan reset password.
        </p>

        <div id="form-message"></div>

        <?= form_open('forgot-password', array(
            'class' => 'ajax-auth-form'
        )) ?>

            <div class="mb-3">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email akun"
                    required
                >
            </div>

            <button type="submit" class="btn btn-pink w-100">
                Kirim Link Reset
            </button>

        <?= form_close() ?>

        <p class="footer-text">
            <a href="<?= site_url('login') ?>">
                Kembali ke Login
            </a>
        </p>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>

</body>
</html>
