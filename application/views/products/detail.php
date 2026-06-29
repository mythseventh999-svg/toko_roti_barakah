<section class="page-hero">
    <div class="container">
        <a class="text-success fw-bold" href="<?= site_url('produk') ?>">Kembali ke katalog</a>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="product-card">
                    <div class="product-media" style="aspect-ratio: 1 / 1;">
                        <img src="<?= product_image($product) ?>" alt="<?= e($product['name']) ?>">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-kicker"><?= e($product['category_name']) ?></span>
                <h1 class="section-title mt-2"><?= e($product['name']) ?></h1>
                <div class="price fs-3 mb-3"><?= rupiah($product['price']) ?></div>
                <p class="fs-5 text-muted"><?= e($product['description']) ?></p>
                <p><span class="badge text-bg-light rounded-pill">Stok <?= (int) $product['stock'] ?></span> <?php if ($product['is_best_seller']): ?><span class="badge badge-soft rounded-pill">Best Seller</span><?php endif; ?></p>
                <form class="checkout-panel mt-4" method="post" action="<?= site_url('keranjang/tambah') ?>">
                    <?= csrf_input() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <label class="form-label" for="quantity">Jumlah</label>
                    <div class="d-flex gap-3">
                        <input class="form-control form-control-lg" type="number" name="quantity" id="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                        <button class="btn btn-green btn-lg rounded-pill px-4" type="submit" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>Tambah</button>
                    </div>
                </form>
            </div>
        </div>
        <?php if (!empty($related)): ?>
            <div class="mt-5">
                <h2 class="section-title h3 mb-4">Produk terkait</h2>
                <div class="row g-4">
                    <?php foreach ($related as $item): ?>
                        <div class="col-sm-6 col-lg-3">
                            <article class="product-card">
                                <a href="<?= site_url('produk/'.$item['slug']) ?>">
                                    <div class="product-media"><img src="<?= product_image($item) ?>" alt="<?= e($item['name']) ?>"></div>
                                    <div class="product-body">
                                        <h3 class="h6 mb-1"><?= e($item['name']) ?></h3>
                                        <span class="price"><?= rupiah($item['price']) ?></span>
                                    </div>
                                </a>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
