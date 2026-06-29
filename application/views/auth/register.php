<section class="auth-card">
    <span class="section-kicker">Akun pelanggan</span>
    <h1 class="section-title h2 mt-2 mb-3">Buat akun baru</h1>
    <p class="text-muted mb-4">Satu akun untuk keranjang, checkout, notifikasi, dan riwayat pesanan.</p>
    <form method="post" action="<?= site_url('register') ?>">
        <?= csrf_input() ?>
        <div class="mb-3">
            <label class="form-label" for="name">Nama</label>
            <input class="form-control" type="text" name="name" id="name" value="<?= e(old('name')) ?>" required>
            <?= form_error('name') ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" name="email" id="email" value="<?= e(old('email')) ?>" required>
            <?= form_error('email') ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">Nomor HP</label>
            <input class="form-control" type="text" name="phone" id="phone" value="<?= e(old('phone')) ?>" required>
            <?= form_error('phone') ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="address">Alamat</label>
            <textarea class="form-control" name="address" id="address" rows="3" required><?= e(old('address')) ?></textarea>
            <?= form_error('address') ?>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" type="password" name="password" id="password" required>
            <?= form_error('password') ?>
        </div>
        <button class="btn btn-green btn-lg w-100 rounded-pill" type="submit">Register</button>
    </form>
    <p class="mt-4 mb-0 text-center">Sudah punya akun? <a class="fw-bold text-success" href="<?= site_url('login') ?>">Login</a></p>
</section>
