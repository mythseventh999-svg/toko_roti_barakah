<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Keranjang</span>
        <h1 class="section-title mt-2 mb-0">Cek pesanan sebelum checkout</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if (empty($items)): ?>
            <div class="order-panel text-center">
                <h2 class="h4">Keranjang kosong</h2>
                <p class="text-muted">Pilih roti favoritmu dulu dari katalog.</p>
                <a class="btn btn-green rounded-pill px-4" href="<?= site_url('produk') ?>">Lihat Produk</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-shell table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex gap-3 align-items-center">
                                                <img class="cart-thumb" src="<?= product_image($item) ?>" alt="<?= e($item['name']) ?>">
                                                <div><strong><?= e($item['name']) ?></strong><br><small class="text-muted"><?= rupiah($item['price']) ?></small></div>
                                            </div>
                                        </td>
                                        <td>
                                            <form class="d-flex gap-2" method="post" action="<?= site_url('keranjang/update') ?>">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                                <input class="form-control" style="max-width:90px" type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>">
                                                <button class="btn btn-outline-dark rounded-pill" type="submit">Update</button>
                                            </form>
                                        </td>
                                        <td><strong><?= rupiah($item['subtotal']) ?></strong></td>
                                        <td>
                                            <form method="post" action="<?= site_url('keranjang/hapus') ?>" data-confirm="Hapus item ini?">
                                                <?= csrf_input() ?>
                                                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                                                <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4">
                    <aside class="checkout-panel">
                        <h2 class="h4">Ringkasan</h2>
                        <div class="d-flex justify-content-between my-3"><span>Total</span><strong><?= rupiah($total) ?></strong></div>
                        <a class="btn btn-green btn-lg w-100 rounded-pill" href="<?= site_url('checkout') ?>">Checkout</a>
                    </aside>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
