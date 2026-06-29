<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Invoice</span>
        <h1 class="section-title mt-2 mb-1"><?= e($order['invoice_number']) ?></h1>
        <span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="order-panel mb-4">
                    <h2 class="h4 mb-3">Item pesanan</h2>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span><?= e(isset($item['product_name']) ? $item['product_name'] : $item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                            <strong><?= rupiah($item['subtotal']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between fs-5 mt-3"><span>Total</span><strong><?= rupiah($order['total_amount']) ?></strong></div>
                </div>
                <div class="order-panel">
                    <h2 class="h4 mb-3">Timeline status</h2>
                    <div class="timeline">
                        <?php foreach ($histories as $history): ?>
                            <div class="timeline-item">
                                <strong><?= e($history['status']) ?></strong>
                                <p class="text-muted mb-1"><?= e($history['note']) ?></p>
                                <small><?= tanggal_indo($history['created_at']) ?> oleh <?= e(isset($history['changed_by_name']) ? $history['changed_by_name'] : 'Sistem') ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <aside class="order-panel">
                    <h2 class="h4">Data pelanggan</h2>
                    <p class="mb-1"><strong><?= e($order['customer_name']) ?></strong></p>
                    <p class="text-muted mb-1"><?= e($order['customer_phone']) ?></p>
                    <p class="text-muted"><?= e($order['customer_address']) ?></p>
                    <hr>
                    <p class="mb-1">Pembayaran</p>
                    <strong><?= e($order['payment_method']) ?></strong>
                    <?php if (!empty($order['notes'])): ?>
                        <hr><p class="mb-1">Catatan</p><p class="text-muted mb-0"><?= e($order['notes']) ?></p>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</section>
