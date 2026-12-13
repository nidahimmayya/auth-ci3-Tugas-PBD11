
<?php
$this->load->view('templates/header', array(
    'title' => 'Login',
    'body_class' => 'auth-body'
));
?>

<div class="login-wrapper">

    <!-- LEFT SECTION -->
    <div class="login-visual">
        <div class="visual-content">

            <div class="brand-logo">
                <div class="brand-icon">S</div>
                <span>StudyMate</span>
            </div>

            <div class="visual-heading">
                <span class="visual-tag">YOUR ACADEMIC COMPANION</span>

                <h1>
                    Welcome<br>
                    Back to Your<br>
                    Learning Journey.
                </h1>

                <p>
                    Organize your academic life, manage your tasks,
                    and achieve your goals with StudyMate.
                </p>
            </div>

            <div class="visual-bottom">
                <span>PLAN · LEARN · ACHIEVE</span>
            </div>

        </div>
    </div>


    <!-- RIGHT SECTION -->
    <div class="login-form-section">

        <div class="form-container">

            <div class="form-heading">
                <span class="form-eyebrow">WELCOME BACK</span>

                <h2>Login</h2>

                <p>
                    Masuk ke akunmu dan lanjutkan perjalanan belajarmu.
                </p>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
    <div class="toast-notification toast-success" id="flashToast">
        <div class="toast-icon">✓</div>
        <div class="toast-content">
            <strong>Berhasil!</strong>
            <p><?= html_escape($this->session->flashdata('success')) ?></p>
        </div>
        <button type="button" class="toast-close" onclick="closeToast()">
            &times;
        </button>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="toast-notification toast-error" id="flashToast">
            <div class="toast-icon">!</div>
            <div class="toast-content">
                <strong>Login Gagal</strong>
                <p><?= html_escape($this->session->flashdata('error')) ?></p>
            </div>
            <button type="button" class="toast-close" onclick="closeToast()">
                &times;
            </button>
        </div>
    <?php endif; ?>

    <?php if (validation_errors()): ?>
        <div class="toast-notification toast-error" id="flashToast">
            <div class="toast-icon">!</div>
            <div class="toast-content">
                <strong>Periksa Kembali</strong>
                <p><?= strip_tags(validation_errors()) ?></p>
            </div>
            <button type="button" class="toast-close" onclick="closeToast()">
                &times;
            </button>
        </div>
    <?php endif; ?>

            <!-- LOGIN FORM -->
            <?= form_open('login') ?>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="<?= set_value('email') ?>"
                        autocomplete="username"
                        required
                    >
                </div>


                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="loginPassword"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="login-toggle-password"
                            onclick="toggleLoginPassword()"
                            aria-label="Tampilkan password"
                        >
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

                <script>
                function closeToast() {
                const toast = document.getElementById('flashToast');

                    if (toast) {
                        toast.classList.add('toast-hide');

                        setTimeout(function () {
                            toast.remove();
                        }, 300);
                    }
                }

                document.addEventListener('DOMContentLoaded', function () {
                    const toast = document.getElementById('flashToast');

                        if (toast) {
                            setTimeout(function () {
                                closeToast();
                            }, 4000);
                        }
                });
                </script>
                <div class="forgot-password">
                    <a href="<?= site_url('forgot-password') ?>">
                        Forgot Password?
                    </a>
                </div>


                <button type="submit" class="btn-login">
                    Masuk
                    <span>&rarr;</span>
                </button>

            <?= form_close() ?>


            <div class="register-link">
                Belum punya akun?
                <a href="<?= site_url('register') ?>">
                    Create Account
                </a>
            </div>


            <div class="form-footer">
                © 2026 StudyMate. All rights reserved.
            </div>

        </div>

    </div>

</div>


<script>
function toggleLoginPassword() {
    const password = document.getElementById('loginPassword');
    const icon = document.getElementById('passwordIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.textContent = 'Hide';
    } else {
        password.type = 'password';
        icon.textContent = 'Show';
    }
}
</script>

<?php $this->load->view('templates/footer'); ?>
