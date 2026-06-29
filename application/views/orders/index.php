<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Pesanan</span>
        <h1 class="section-title mt-2 mb-0">Riwayat pesananmu</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="table-shell table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Invoice</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?= e($order['invoice_number']) ?></strong></td>
                            <td><?= tanggal_indo($order['created_at']) ?></td>
                            <td><span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span></td>
                            <td><?= rupiah($order['total_amount']) ?></td>
                            <td><a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('pesanan/'.$order['invoice_number']) ?>">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-5">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
