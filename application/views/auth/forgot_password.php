<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$success = $this->session->flashdata('success');
$error = $this->session->flashdata('error');
$reset_link = $this->session->flashdata('reset_link');
$validation_message = trim(strip_tags(validation_errors()));

$this->load->view('templates/header', array(
    'title' => 'Lupa Password',
    'body_class' => 'auth-body'
));

$has_notification = $success || $error || $reset_link || $validation_message;
?>

<div class="forgot-wrapper">

    <!-- LEFT VISUAL -->
    <div class="forgot-visual">

        <div class="forgot-brand">
            <span class="forgot-brand-icon">S</span>
            <span>Study<span>Mate</span></span>
        </div>

        <div class="forgot-visual-content">

            <div class="forgot-illustration">
                <div class="illustration-circle circle-large"></div>
                <div class="illustration-circle circle-small"></div>

                <div class="illustration-lock">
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
                        <circle cx="12" cy="16" r="1"/>
                    </svg>
                </div>
            </div>

            <h2>Jangan Khawatir!</h2>

            <p>
                Lupa password bukan masalah.
                Pulihkan akunmu dan lanjutkan perjalanan
                akademik bersama StudyMate.
            </p>

        </div>

        <div class="forgot-visual-footer">
            Your academic journey starts here.
        </div>

    </div>


    <!-- RIGHT FORM -->
    <div class="forgot-form-section">

        <div class="forgot-form-container">

            <a href="<?= site_url('login') ?>" class="forgot-back-link">
                <span>&larr;</span> Kembali ke Login
            </a>

            <div class="forgot-form-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="27"
                     height="27"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
            </div>

            <div class="page-kicker">PEMULIHAN AKUN</div>

            <h1>Lupa Password?</h1>

            <p class="forgot-description">
                Jangan khawatir! Masukkan alamat email yang
                terdaftar dan kami akan membantu membuat
                link untuk mengatur ulang password-mu.
            </p>

            <?= form_open('forgot-password') ?>

                <div class="mb-4">

                    <label for="forgot-email" class="form-label">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="forgot-email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="<?= html_escape(set_value('email')) ?>"
                        autocomplete="email"
                        required
                    >

                </div>

                <button type="submit" class="btn-forgot-submit">
                    Buat Link Reset
                    <span>&rarr;</span>
                </button>

            <?= form_close() ?>

            <div class="forgot-bottom-text">
                Ingat password-mu?
                <a href="<?= site_url('login') ?>">Masuk sekarang</a>
            </div>

        </div>

    </div>

</div>


<?php if ($has_notification): ?>

<!-- NOTIFICATION MODAL -->
<div class="modal fade"
     id="forgotNotification"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content forgot-modal-content">

            <div class="modal-body text-center">

                <?php if ($success || $reset_link): ?>

                    <div class="notification-icon notification-success">
                        &#10003;
                    </div>

                    <h5>Berhasil!</h5>

                    <p>
                        <?= html_escape($success ?: 'Link reset password berhasil dibuat.') ?>
                    </p>

                    <?php if ($reset_link): ?>
                        <div class="reset-link-box">
                            <span>Link reset password:</span>
                            <a href="<?= html_escape($reset_link) ?>"
                               class="text-break"
                               target="_blank">
                                <?= html_escape($reset_link) ?>
                            </a>
                        </div>
                    <?php endif; ?>

                <?php else: ?>

                    <div class="notification-icon notification-error">
                        !
                    </div>

                    <h5>
                        <?= $error ? 'Terjadi Kesalahan' : 'Periksa Kembali' ?>
                    </h5>

                    <p>
                        <?= html_escape($error ?: $validation_message) ?>
                    </p>

                <?php endif; ?>

                <button type="button"
                        class="btn-notification"
                        data-bs-dismiss="modal">
                    Mengerti
                </button>

            </div>

        </div>
    </div>
</div>

<?php endif; ?>


<?php if ($has_notification): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('forgotNotification');

    if (modalElement && typeof bootstrap !== 'undefined') {
        const notificationModal = new bootstrap.Modal(modalElement);
        notificationModal.show();
    }
});
</script>
<?php endif; ?>


<?php $this->load->view('templates/footer'); ?>
