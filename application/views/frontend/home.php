<section class="hero-band">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="section-kicker text-warning">Premium lokal bakery</span>
                <h1 class="hero-title mt-3">Roti Hangat, Fresh Setiap Hari</h1>
                <p class="hero-copy mt-4">Toko Roti Barakah menghadirkan roti lembut, pastry wangi butter, dan paket keluarga yang siap dipesan online dengan status pesanan yang jelas.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a class="btn btn-gold btn-lg rounded-pill px-4" href="<?= site_url('produk') ?>">Lihat Produk</a>
                    <a class="btn btn-outline-light btn-lg rounded-pill px-4" href="<?= site_url('produk') ?>">Pesan Sekarang</a>
                </div>
                <div class="row g-3 mt-4">
                    <div class="col-sm-4"><div class="hero-stat"><strong>06.00</strong><br><span class="text-white-70">mulai fresh</span></div></div>
                    <div class="col-sm-4"><div class="hero-stat"><strong>8+</strong><br><span class="text-white-70">produk favorit</span></div></div>
                    <div class="col-sm-4"><div class="hero-stat"><strong>3 role</strong><br><span class="text-white-70">admin, kasir, pelanggan</span></div></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual">
                    <img src="<?= base_url('assets/frontend/img/hero-bakery.svg') ?>" alt="Roti dan pastry segar Toko Roti Barakah">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-kicker">Best seller</span>
                <h2 class="section-title mt-2 mb-0">Favorit pelanggan pagi ini</h2>
            </div>
            <a class="btn btn-outline-dark rounded-pill px-4" href="<?= site_url('produk') ?>">Semua Produk</a>
        </div>
        <div class="row g-4">
            <?php foreach ($best_sellers as $product): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="product-card">
                        <a href="<?= site_url('produk/'.$product['slug']) ?>">
                            <div class="product-media"><img src="<?= product_image($product) ?>" alt="<?= e($product['name']) ?>"></div>
                        </a>
                        <div class="product-body">
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <span class="badge badge-soft rounded-pill">Best Seller</span>
                                <small class="text-muted">Stok <?= (int) $product['stock'] ?></small>
                            </div>
                            <h3 class="h5 mb-1"><?= e($product['name']) ?></h3>
                            <p class="text-muted small mb-3"><?= e($product['category_name']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price"><?= rupiah($product['price']) ?></span>
                                <a class="btn btn-sm btn-green rounded-pill" href="<?= site_url('produk/'.$product['slug']) ?>">Detail</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section-pad pt-0">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <span class="section-kicker">Kategori</span>
                <h2 class="section-title mt-2">Pilih sesuai momen makanmu</h2>
                <p class="text-muted">Dari roti manis cepat saji sampai paket sarapan keluarga, semua dikurasi agar katalog tetap mudah dipindai.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <?php foreach ($categories as $category): ?>
                        <div class="col-sm-6">
                            <a class="category-card d-block" href="<?= site_url('produk?kategori='.$category['slug']) ?>">
                                <h3 class="h5"><?= e($category['name']) ?></h3>
                                <p class="text-muted mb-0"><?= e($category['description']) ?></p>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pad dark-feature">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="section-kicker text-warning">Promo harian</span>
                <h2 class="section-title text-white mt-2">Paket Sarapan Barakah</h2>
                <p class="text-white-70 fs-5">Satu paket roti tawar premium, croissant butter, dan roti manis pilihan untuk meja makan yang lebih siap.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a class="btn btn-light btn-lg rounded-pill px-4" href="<?= site_url('produk/paket-sarapan-barakah') ?>">Pesan Paket</a>
            </div>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <span class="section-kicker">Keunggulan</span>
                <h2 class="section-title mt-2">Rapi untuk pelanggan, nyaman untuk tim toko</h2>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="category-card"><h3 class="h6">Fresh harian</h3><p class="small text-muted mb-0">Produk dibuat dan dicek setiap hari.</p></div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="category-card"><h3 class="h6">Status jelas</h3><p class="small text-muted mb-0">Pelanggan bisa memantau progres pesanan.</p></div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="category-card"><h3 class="h6">Dashboard operasional</h3><p class="small text-muted mb-0">Admin dan kasir punya alur kerja terpisah.</p></div>
            </div>
        </div>
        <div class="row g-4 mt-4">
            <div class="col-md-4"><div class="testimonial"><strong>Rasanya lembut.</strong><p class="text-muted mb-0 mt-2">Paket sarapannya praktis untuk keluarga.</p></div></div>
            <div class="col-md-4"><div class="testimonial"><strong>Pesanan gampang dipantau.</strong><p class="text-muted mb-0 mt-2">Statusnya jelas dari diproses sampai siap diambil.</p></div></div>
            <div class="col-md-4"><div class="testimonial"><strong>Katalognya rapi.</strong><p class="text-muted mb-0 mt-2">Foto besar dan harga gampang dibaca.</p></div></div>
        </div>
    </div>
</section>
