
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reset Password - Pink Auth 12</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <div class="logo">♡</div>

        <h3>Reset Password</h3>

        <p class="subtitle">
            Masukkan password baru kamu.
        </p>

        <div id="form-message"></div>

        <?= form_open('reset-password/' . $token, array(
            'class' => 'ajax-auth-form'
        )) ?>

            <div class="mb-3">
                <label>Password Baru</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn btn-pink w-100">
                Simpan Password Baru
            </button>

        <?= form_close() ?>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>

</body>
</html>
