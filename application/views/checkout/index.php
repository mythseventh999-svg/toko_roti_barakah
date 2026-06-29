<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Checkout</span>
        <h1 class="section-title mt-2 mb-0">Lengkapi data pengiriman</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <form method="post" action="<?= site_url('checkout') ?>">
            <?= csrf_input() ?>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="checkout-panel">
                        <div class="mb-3">
                            <label class="form-label" for="customer_name">Nama pelanggan</label>
                            <input class="form-control" type="text" name="customer_name" id="customer_name" value="<?= e(old('customer_name', current_user('name'))) ?>" required>
                            <?= form_error('customer_name') ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="customer_phone">Nomor HP</label>
                            <input class="form-control" type="text" name="customer_phone" id="customer_phone" value="<?= e(old('customer_phone', current_user('phone'))) ?>" required>
                            <?= form_error('customer_phone') ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="customer_address">Alamat</label>
                            <textarea class="form-control" name="customer_address" id="customer_address" rows="4" required><?= e(old('customer_address', current_user('address'))) ?></textarea>
                            <?= form_error('customer_address') ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="payment_method">Metode pembayaran</label>
                            <select class="form-select" name="payment_method" id="payment_method" required>
                                <option value="COD">COD</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                            <?= form_error('payment_method') ?>
                        </div>
                        <div>
                            <label class="form-label" for="notes">Catatan</label>
                            <textarea class="form-control" name="notes" id="notes" rows="3"><?= e(old('notes')) ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <aside class="checkout-panel">
                        <h2 class="h4 mb-3">Ringkasan pesanan</h2>
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                                <span><?= e($item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                                <strong><?= rupiah($item['subtotal']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between fs-5 mt-3"><span>Total</span><strong><?= rupiah($total) ?></strong></div>
                        <button class="btn btn-green btn-lg rounded-pill w-100 mt-4" type="submit">Buat Pesanan</button>
                    </aside>
                </div>
            </div>
        </form>
    </div>
</section>
