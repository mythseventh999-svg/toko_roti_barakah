<div class="row g-4">
    <div class="col-xl-8">
        <section class="admin-card mb-4">
            <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                <div>
                    <span class="section-kicker">Invoice</span>
                    <h2 class="h3 mb-0"><?= e($order['invoice_number']) ?></h2>
                </div>
                <span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill align-self-start"><?= e($order['status']) ?></span>
            </div>
            <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?= e(isset($item['product_name']) ? $item['product_name'] : $item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                    <strong><?= rupiah($item['subtotal']) ?></strong>
                </div>
            <?php endforeach; ?>
            <div class="d-flex justify-content-between fs-5 mt-3"><span>Total</span><strong><?= rupiah($order['total_amount']) ?></strong></div>
        </section>

        <section class="admin-card">
            <h2 class="h4 mb-3">Timeline</h2>
            <div class="timeline">
                <?php foreach ($histories as $history): ?>
                    <div class="timeline-item">
                        <strong><?= e($history['status']) ?></strong>
                        <p class="text-muted mb-1"><?= e($history['note']) ?></p>
                        <small><?= tanggal_indo($history['created_at']) ?> oleh <?= e(isset($history['changed_by_name']) ? $history['changed_by_name'] : 'Sistem') ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-card mb-4">
            <h2 class="h4">Data pelanggan</h2>
            <p class="mb-1"><strong><?= e($order['customer_name']) ?></strong></p>
            <p class="text-muted mb-1"><?= e($order['customer_phone']) ?></p>
            <p class="text-muted"><?= e($order['customer_address']) ?></p>
            <p class="mb-0"><strong>Pembayaran:</strong> <?= e($order['payment_method']) ?></p>
        </section>
        <section class="admin-card">
            <h2 class="h4">Update status</h2>
            <?php if (empty($statuses)): ?>
                <p class="text-muted mb-0">Status pesanan sudah final.</p>
            <?php else: ?>
                <form method="post" action="<?= $update_url ?>">
                    <?= csrf_input() ?>
                    <div class="mb-3">
                        <label class="form-label" for="status">Status baru</label>
                        <select class="form-select" name="status" id="status" required>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?= e($status) ?>"><?= e($status) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="note">Catatan</label>
                        <textarea class="form-control" name="note" id="note" rows="3"></textarea>
                    </div>
                    <button class="btn btn-green rounded-pill w-100" type="submit">Simpan Status</button>
                </form>
            <?php endif; ?>
        </section>
    </div>
</div>
