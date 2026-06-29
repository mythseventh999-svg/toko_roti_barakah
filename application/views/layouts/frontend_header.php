<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($title) ? $title.' - Toko Roti Barakah' : 'Toko Roti Barakah') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/barakah.css') ?>">
</head>
<body class="front-body">
<nav class="navbar navbar-expand-lg barakah-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand brand-lockup" href="<?= site_url('/') ?>" aria-label="Toko Roti Barakah">
            <span class="brand-mark">BR</span>
            <span>
                <strong>Toko Roti Barakah</strong>
                <small>Fresh bakery</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#frontNav" aria-controls="frontNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="frontNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('produk') ?>">Produk</a></li>
                <?php if (is_logged_in() && current_user('role') === 'pelanggan'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('pesanan') ?>">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= site_url('notifikasi') ?>">Notifikasi</a></li>
                <?php endif; ?>
            </ul>
            <div class="nav-actions">
                <?php if (is_logged_in()): ?>
                    <?php if (current_user('role') === 'pelanggan'): ?>
                        <a class="icon-pill" href="<?= site_url('keranjang') ?>" title="Keranjang" aria-label="Keranjang">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 8h11l-.8 10.2a2 2 0 0 1-2 1.8H9.3a2 2 0 0 1-2-1.8L6.5 8Z"/><path d="M9 8a3 3 0 0 1 6 0"/><path d="M9 12h6"/></svg>
                            <span><?= (int) $cart_count ?></span>
                        </a>
                    <?php elseif (current_user('role') === 'admin'): ?>
                        <a class="btn btn-outline-dark btn-sm rounded-pill px-3" href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
                    <?php elseif (current_user('role') === 'kasir'): ?>
                        <a class="btn btn-outline-dark btn-sm rounded-pill px-3" href="<?= site_url('kasir/dashboard') ?>">Kasir</a>
                    <?php endif; ?>
                    <a class="btn btn-green btn-sm rounded-pill px-3" href="<?= site_url('logout') ?>">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-dark btn-sm rounded-pill px-3" href="<?= site_url('login') ?>">Login</a>
                    <a class="btn btn-green btn-sm rounded-pill px-3" href="<?= site_url('register') ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="container mt-3"><div class="alert alert-success barakah-alert"><?= e($this->session->flashdata('success')) ?></div></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="container mt-3"><div class="alert alert-danger barakah-alert"><?= e($this->session->flashdata('error')) ?></div></div>
    <?php endif; ?>
