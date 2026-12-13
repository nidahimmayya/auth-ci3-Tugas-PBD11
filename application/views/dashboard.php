<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @var string $nama
 * @var string $email
 */

$this->load->view('templates/header', array(
    'title' => 'Dashboard'
));
?>

<div class="dashboard-page">

    <div class="dashboard-container">

        <!-- Navbar -->
        <nav class="dashboard-navbar">
            <a href="<?= site_url('dashboard') ?>" class="dashboard-brand">
                <span class="brand-icon">S</span>
                <span>Study<span class="brand-highlight">Mate</span></span>
            </a>

            <div class="dashboard-nav-right">
                <span class="user-status">
                    <span class="status-dot"></span>
                    Aktif
                </span>

                <a href="<?= site_url('logout') ?>"
                    class="btn-logout-icon"
                    title="Logout"
                    aria-label="Logout">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="19"
                        height="19"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>

                    </svg>

                </a>
            </div>
        </nav>

        <!-- Welcome Section -->
        <section class="dashboard-welcome">

            <div class="welcome-content">
                <div class="dashboard-kicker">
                    STUDENT ACADEMIC PLANNER
                </div>

                <h1>
                    Halo, <?= html_escape($nama) ?>!
                </h1>

                <p>
                    Selamat datang di StudyMate.
                    Saatnya mengatur aktivitas akademikmu
                    dan mencapai target belajar.
                </p>
            </div>

            <div class="welcome-decoration">
                <div class="decoration-circle circle-one"></div>
                <div class="decoration-circle circle-two"></div>
                <div class="decoration-text">SM</div>
            </div>

        </section>

        <!-- Dashboard Content -->
        <section class="dashboard-content">

            <div class="section-heading">
                <div>
                    <div class="dashboard-kicker">OVERVIEW</div>
                    <h2>Informasi Akun</h2>
                    <p>Informasi mengenai akun StudyMate kamu.</p>
                </div>
            </div>

            <div class="account-card">

                <div class="account-card-header">
                    <div class="account-avatar">
                        <?= strtoupper(substr($nama ?: 'P', 0, 1)) ?>
                    </div>

                    <div>
                        <span class="account-label">PROFIL PENGGUNA</span>
                        <h3><?= html_escape($nama) ?></h3>
                        <p><?= html_escape($email) ?></p>
                    </div>
                </div>

                <div class="account-divider"></div>

                <div class="account-details">

                    <div class="account-detail-item">
                        <span class="detail-icon">@</span>
                        <div>
                            <span class="detail-label">Email</span>
                            <strong><?= html_escape($email) ?></strong>
                        </div>
                    </div>

                    <div class="account-detail-item">
                        <span class="detail-icon">&#10003;</span>
                        <div>
                            <span class="detail-label">Status Akun</span>
                            <strong class="account-active">Terverifikasi Login</strong>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- Footer -->
        <footer class="dashboard-footer">
            <span>© <?= date('Y') ?> StudyMate.</span>
            <span>Your academic journey starts here.</span>
        </footer>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>
