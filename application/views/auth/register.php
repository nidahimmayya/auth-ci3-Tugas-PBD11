<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$this->load->view('templates/header', [
    'page_title' => 'Create Account | StudyMate',
    'body_class' => 'auth-body'
]);
?>

<div class="register-wrapper">

    <!-- LEFT SECTION -->
    <div class="register-visual">

        <div class="visual-content">

            <div class="brand-logo">
                <div class="brand-icon">S</div>
                <span>StudyMate</span>
            </div>

            <div class="visual-heading">
                <span class="visual-tag">YOUR ACADEMIC COMPANION</span>

                <h1>Make your<br>study journey<br>more organized.</h1>

                <p>
                    Plan your schedule, manage your tasks,
                    and achieve your academic goals with StudyMate.
                </p>
            </div>

            <div class="visual-bottom">
                <span>PLAN BETTER. STUDY SMARTER.</span>
            </div>

        </div>

    </div>

    <!-- RIGHT SECTION -->
    <div class="register-form-section">

        <div class="form-container">

            <div class="form-heading">
                <span class="form-eyebrow">GET STARTED</span>

                <h2>Create Account</h2>

                <p>
                    Start organizing your academic journey today.
                </p>
            </div>

            <!-- FLASHDATA ERROR -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= html_escape($this->session->flashdata('error')); ?>
                </div>
            <?php endif; ?>

            <!-- FLASHDATA SUCCESS -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <?= html_escape($this->session->flashdata('success')); ?>
                </div>
            <?php endif; ?>

            <!-- VALIDATION ERROR -->
            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <!-- REGISTER FORM -->
            <?= form_open('register'); ?>

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama anda"
                        value="<?= html_escape(set_value('name')); ?>"
                        required
                        autocomplete="name"
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email 
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Masukkan Email anda"
                        value="<?= html_escape(set_value('email')); ?>"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Buat password anda"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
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

                    <small class="input-hint">
                        Gunakan password yang aman untuk akun Anda.
                    </small>
                </div>

                <div class="mb-4">
                    <label for="passconf" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="passconf"
                            name="passconf"
                            placeholder="Masukkan kembali password anda"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="passconf"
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

                <button type="submit" class="btn-register">
                    Daftar
                    <span>→</span>
                </button>

            <?= form_close(); ?>

            <div class="login-link">
                Sudah punya akun?
                <a href="<?= site_url('login'); ?>">Login</a>
            </div>
            
            <script>
            document.addEventListener('DOMContentLoaded', function () {

                document.querySelectorAll('.toggle-password').forEach(function(button) {

                    button.addEventListener('click', function() {

                        const targetId = this.getAttribute('data-target');
                        const passwordInput = document.getElementById(targetId);

                        if (!passwordInput) return;

                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            this.setAttribute('aria-label', 'Sembunyikan password');
                        } else {
                            passwordInput.type = 'password';
                            this.setAttribute('aria-label', 'Tampilkan password');
                        }

                    });

                });

            });
            </script>
            
            <div class="form-footer">
                © <?= date('Y'); ?> StudyMate. All rights reserved.
            </div>

        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>
