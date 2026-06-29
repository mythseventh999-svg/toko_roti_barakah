<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Katalog</span>
        <h1 class="section-title mt-2 mb-2">Pilih roti favoritmu</h1>
        <p class="text-muted mb-0">Search, filter kategori, dan sort harga untuk menemukan pesanan yang pas.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <form class="filter-panel mb-4" method="get" action="<?= site_url('produk') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label" for="q">Cari produk</label>
                    <input class="form-control" type="search" name="q" id="q" value="<?= e($filters['search']) ?>" placeholder="Roti coklat, croissant...">
                </div>
                <div class="col-lg-3">
                    <label class="form-label" for="kategori">Kategori</label>
                    <select class="form-select" name="kategori" id="kategori">
                        <option value="">Semua kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['slug']) ?>" <?= $filters['category'] === $category['slug'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label" for="sort">Sort</label>
                    <select class="form-select" name="sort" id="sort">
                        <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga termurah</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga termahal</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <button class="btn btn-green w-100 rounded-pill" type="submit">Terapkan</button>
                </div>
            </div>
        </form>

        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <article class="product-card">
                        <a href="<?= site_url('produk/'.$product['slug']) ?>">
                            <div class="product-media"><img src="<?= product_image($product) ?>" alt="<?= e($product['name']) ?>"></div>
                        </a>
                        <div class="product-body">
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <span class="badge text-bg-light rounded-pill"><?= e($product['category_name']) ?></span>
                                <?php if ($product['is_best_seller']): ?><span class="badge badge-soft rounded-pill">Best Seller</span><?php endif; ?>
                            </div>
                            <h2 class="h5 mb-1"><?= e($product['name']) ?></h2>
                            <p class="small text-muted mb-3">Stok <?= (int) $product['stock'] ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="price"><?= rupiah($product['price']) ?></span>
                                <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('produk/'.$product['slug']) ?>">Detail</a>
                            </div>
                            <form method="post" action="<?= site_url('keranjang/tambah') ?>">
                                <?= csrf_input() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-green w-100 rounded-pill" type="submit" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>><?= $product['stock'] <= 0 ? 'Habis' : 'Tambah ke Keranjang' ?></button>
                            </form>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <div class="col-12"><div class="order-panel text-center">Produk belum ditemukan.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>
