<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($title) ? $title.' - Admin Barakah' : 'Admin Barakah') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/barakah.css') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand-lockup sidebar-brand" href="<?= site_url('admin/dashboard') ?>">
            <span class="brand-mark">BR</span>
            <span><strong>Barakah</strong><small>Admin</small></span>
        </a>
        <nav class="sidebar-nav">
            <a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
            <a href="<?= site_url('admin/produk') ?>">Produk</a>
            <a href="<?= site_url('admin/kategori') ?>">Kategori</a>
            <a href="<?= site_url('admin/pesanan') ?>">Pesanan</a>
            <a href="<?= site_url('admin/user') ?>">User</a>
            <a href="<?= site_url('admin/laporan') ?>">Laporan</a>
        </nav>
        <a class="sidebar-logout" href="<?= site_url('logout') ?>">Logout</a>
    </aside>
    <section class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="eyebrow">Toko Roti Barakah</span>
                <h1><?= e(isset($title) ? $title : 'Dashboard') ?></h1>
            </div>
            <div class="topbar-user">
                <span><?= e(current_user('name')) ?></span>
                <small><?= e(current_user('role')) ?></small>
            </div>
        </header>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success barakah-alert"><?= e($this->session->flashdata('success')) ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger barakah-alert"><?= e($this->session->flashdata('error')) ?></div>
        <?php endif; ?>
