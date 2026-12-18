
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Pink Auth 12</title>

    <link rel="stylesheet"
          href="http://localhost/auth12/assets/css/style.css?v=10">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="logo">♡</div>

        <h3>Welcome Back!</h3>

        <p class="subtitle">
            Silakan login ke akun kamu.
        </p>

        <div id="form-message"></div>

        <?= form_open('login', array(
            'class' => 'ajax-auth-form'
        )) ?>

            <div class="mb-3">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="text-end mb-3">
                <a href="<?= site_url('forgot-password') ?>">
                    Lupa Password?
                </a>
            </div>

            <button type="submit" class="btn btn-pink w-100">
                Login
            </button>

        <?= form_close() ?>

        <p class="footer-text">
            Belum punya akun?
            <a href="<?= site_url('register') ?>">
                Daftar Sekarang
            </a>
        </p>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>

</body>
</html>
