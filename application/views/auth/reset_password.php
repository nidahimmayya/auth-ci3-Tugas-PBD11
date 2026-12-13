<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$validation_message = trim(strip_tags(validation_errors()));

$this->load->view('templates/header', array(
    'title' => 'Reset Password',
    'body_class' => 'auth-body'
));
?>

<div class="reset-wrapper">

    <!-- LEFT VISUAL -->
    <div class="reset-visual">

        <div class="reset-brand">
            <span class="reset-brand-icon">S</span>
            <span>Study<span>Mate</span></span>
        </div>

        <div class="reset-visual-content">

            <div class="reset-illustration">
                <div class="reset-circle circle-large"></div>
                <div class="reset-circle circle-small"></div>

                <div class="reset-lock-icon">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="72"
                         height="72"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        <path d="M12 15v3"/>
                    </svg>
                </div>
            </div>

            <h2>Amankan Akunmu!</h2>

            <p>
                Buat password baru yang kuat dan mudah kamu ingat.
                Jaga keamanan akun agar perjalanan akademikmu
                bersama StudyMate tetap terlindungi.
            </p>

        </div>

        <div class="reset-visual-footer">
            Your academic journey starts here.
        </div>

    </div>


    <!-- RIGHT FORM -->
    <div class="reset-form-section">

        <div class="reset-form-container">

            <a href="<?= site_url('login') ?>" class="reset-back-link">
                <span>&larr;</span> Kembali ke Login
            </a>

            <div class="reset-form-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="27"
                     height="27"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>

            <div class="page-kicker">
                KEAMANAN AKUN
            </div>

            <h1>Buat Password Baru</h1>

            <p class="reset-description">
                Silakan masukkan password baru dan konfirmasikan
                password tersebut untuk menyelesaikan proses
                pemulihan akunmu.
            </p>

            <?= form_open(uri_string()) ?>

                <!-- PASSWORD BARU -->
                <div class="mb-3">

                    <label for="new-password" class="form-label">
                        Password Baru
                    </label>

                    <div class="reset-password-field">

                        <input
                            type="password"
                            id="new-password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password baru"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button"
                                class="reset-toggle-password"
                                data-target="new-password"
                                aria-label="Tampilkan password">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="19"
                                 height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>

                    <small class="reset-input-hint">
                        Minimal 6 karakter.
                    </small>

                </div>


                <!-- KONFIRMASI PASSWORD -->
                <div class="mb-4">

                    <label for="confirm-password" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="reset-password-field">

                        <input
                            type="password"
                            id="confirm-password"
                            name="passconf"
                            class="form-control"
                            placeholder="Ulangi password baru"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >

                        <button type="button"
                                class="reset-toggle-password"
                                data-target="confirm-password"
                                aria-label="Tampilkan password">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="19"
                                 height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.6"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>

                    </div>

                </div>


                <button type="submit" class="btn-reset-submit">
                    Simpan Password Baru
                    <span>&rarr;</span>
                </button>

            <?= form_close() ?>

            <div class="reset-bottom-text">
                Pastikan password baru dan konfirmasi password
                yang kamu masukkan sama.
            </div>

        </div>

    </div>

</div>


<!-- VALIDATION MODAL -->
<?php if ($validation_message): ?>

<div class="modal fade"
     id="resetValidationModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content reset-modal-content">

            <div class="modal-body text-center">

                <div class="reset-notification-icon">
                    !
                </div>

                <h5>Periksa Kembali</h5>

                <p>
                    <?= html_escape($validation_message) ?>
                </p>

                <button type="button"
                        class="btn-reset-notification"
                        data-bs-dismiss="modal">
                    Mengerti
                </button>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('resetValidationModal');

    if (modalElement && typeof bootstrap !== 'undefined') {
        const validationModal = new bootstrap.Modal(modalElement);
        validationModal.show();
    }
});
</script>

<?php endif; ?>


<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.reset-toggle-password').forEach(function(button) {

        button.addEventListener('click', function() {

            const input = document.getElementById(
                this.getAttribute('data-target')
            );

            if (!input) return;

            input.type = input.type === 'password' ? 'text' : 'password';

            this.setAttribute(
                'aria-label',
                input.type === 'password'
                    ? 'Tampilkan password'
                    : 'Sembunyikan password'
            );

        });

    });

});
</script>

<?php $this->load->view('templates/footer'); ?>
