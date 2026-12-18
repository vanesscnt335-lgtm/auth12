
$(document).ready(function () {

    // FORM LOGIN, REGISTER, FORGOT, RESET
    $(document).on('submit', '.ajax-auth-form', function (e) {

        e.preventDefault();

        let form = $(this);
        let button = form.find('button[type="submit"]');
        let originalText = button.text();

        button.prop('disabled', true);
        button.text('Memproses...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',

            success: function (response) {

                updateCsrf(response);

                showMessage(
                    response.message,
                    'success'
                );

                // Menampilkan tautan reset password untuk demo
                if (response.reset_link) {

                    let link = $('<a>')
                        .attr('href', response.reset_link)
                        .text(response.reset_link);

                    let linkBox = $('<div>')
                        .addClass('alert alert-info mt-3');

                    linkBox.append(
                        $('<strong>').text('Link Reset Password:')
                    );

                    linkBox.append('<br>');
                    linkBox.append(link);

                    $('#form-message').append(linkBox);
                }

                // Pindah halaman jika berhasil
                if (response.redirect) {

                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 1200);

                }

            },

            error: function (xhr) {

                let response = xhr.responseJSON;

                if (response) {

                    updateCsrf(response);

                    showMessage(
                        response.message || 'Terjadi kesalahan.',
                        'danger'
                    );

                } else {

                    showMessage(
                        'Terjadi kesalahan pada server.',
                        'danger'
                    );

                }

            },

            complete: function () {

                button.prop('disabled', false);
                button.text(originalText);

            }

        });

    });


    // LOGOUT MENGGUNAKAN AJAX
    $(document).on('submit', '#logout-form', function (e) {

        e.preventDefault();

        if (!confirm('Apakah kamu yakin ingin logout?')) {
            return;
        }

        let form = $(this);
        let button = form.find('button[type="submit"]');

        button.prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',

            success: function (response) {

                if (response.redirect) {
                    window.location.href = response.redirect;
                }

            },

            error: function () {

                button.prop('disabled', false);

                alert('Logout gagal. Silakan coba kembali.');

            }

        });

    });


    // MENAMPILKAN PESAN
    function showMessage(message, type) {

        $('#form-message').html('');

        let alertBox = $('<div>')
            .addClass('alert alert-' + type)
            .text(message);

        $('#form-message').append(alertBox);

    }


    // MEMPERBARUI TOKEN CSRF
    function updateCsrf(response) {

        if (!response || !response.csrf) {
            return;
        }

        let tokenName = response.csrf.token_name;
        let tokenHash = response.csrf.token_hash;

        $('input[type="hidden"]').each(function () {

            if ($(this).attr('name') === tokenName) {
                $(this).val(tokenHash);
            }

        });

    }

});
