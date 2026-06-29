<section class="auth-card">
    <span class="section-kicker">Masuk akun</span>
    <h1 class="section-title h2 mt-2 mb-3">Selamat datang kembali</h1>
    <p class="text-muted mb-4">Login untuk memesan roti, memantau pesanan, atau mengelola dashboard toko.</p>
    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_input() ?>
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control form-control-lg" type="email" name="email" id="email" value="<?= e(old('email')) ?>" required>
            <?= form_error('email') ?>
        </div>
        <div class="mb-4">
            <label class="form-label" for="password">Password</label>
            <input class="form-control form-control-lg" type="password" name="password" id="password" required>
            <?= form_error('password') ?>
        </div>
        <button class="btn btn-green btn-lg w-100 rounded-pill" type="submit">Login</button>
    </form>
    <div class="mt-4 small text-muted">
        Admin: admin@barakah.test / admin123<br>
        Kasir: kasir@barakah.test / kasir123<br>
        Pelanggan: pelanggan@barakah.test / pelanggan123
    </div>
    <p class="mt-4 mb-0 text-center">Belum punya akun? <a class="fw-bold text-success" href="<?= site_url('register') ?>">Register</a></p>
</section>
