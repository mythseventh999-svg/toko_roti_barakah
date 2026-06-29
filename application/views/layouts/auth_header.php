<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($title) ? $title.' - Toko Roti Barakah' : 'Auth') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/frontend/css/barakah.css') ?>">
</head>
<body class="auth-body">
<main class="auth-shell">
    <a class="brand-lockup auth-brand" href="<?= site_url('/') ?>">
        <span class="brand-mark">BR</span>
        <span>
            <strong>Toko Roti Barakah</strong>
            <small>Fresh bakery</small>
        </span>
    </a>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success barakah-alert"><?= e($this->session->flashdata('success')) ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger barakah-alert"><?= e($this->session->flashdata('error')) ?></div>
    <?php endif; ?>
