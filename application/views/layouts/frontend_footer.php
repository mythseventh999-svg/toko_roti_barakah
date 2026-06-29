</main>
<footer class="front-footer">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="brand-lockup footer-brand">
                    <span class="brand-mark">BR</span>
                    <span>
                        <strong>Toko Roti Barakah</strong>
                        <small>Roti Hangat, Fresh Setiap Hari</small>
                    </span>
                </div>
                <p class="mt-3 text-white-70">Bakery lokal dengan roti fresh harian, rasa rumahan, dan layanan online yang rapi untuk keluarga Indonesia.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Belanja</h6>
                <a href="<?= site_url('produk') ?>">Katalog</a>
                <a href="<?= site_url('keranjang') ?>">Keranjang</a>
                <a href="<?= site_url('pesanan') ?>">Pesanan</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Akun</h6>
                <a href="<?= site_url('login') ?>">Login</a>
                <a href="<?= site_url('register') ?>">Register</a>
                <a href="<?= site_url('notifikasi') ?>">Notifikasi</a>
            </div>
            <div class="col-lg-3">
                <h6>Outlet</h6>
                <p class="text-white-70 mb-1">Jl. Barakah No. 17, Bandung</p>
                <p class="text-white-70 mb-0">Buka 06.00 - 21.00 WIB</p>
            </div>
        </div>
        <div class="footer-bottom">© <?= date('Y') ?> Toko Roti Barakah. Dibangun dengan CodeIgniter dan Bootstrap.</div>
    </div>
</footer>
<script src="<?= base_url('assets/frontend/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/frontend/js/barakah.js') ?>"></script>
</body>
</html>
