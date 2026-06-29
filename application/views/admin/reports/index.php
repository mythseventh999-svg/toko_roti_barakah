<form class="admin-card mb-4" method="get" action="<?= site_url('admin/laporan') ?>">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="dari">Dari</label>
            <input class="form-control" type="date" name="dari" id="dari" value="<?= e($date_from) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="sampai">Sampai</label>
            <input class="form-control" type="date" name="sampai" id="sampai" value="<?= e($date_to) ?>">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-green rounded-pill flex-fill" type="submit">Filter</button>
            <a class="btn btn-outline-dark rounded-pill flex-fill" href="<?= site_url('admin/laporan/export-csv?dari='.$date_from.'&sampai='.$date_to) ?>">Export CSV</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="stat-card"><span>Total transaksi</span><strong><?= (int) $summary['total_transactions'] ?></strong></div></div>
    <div class="col-md-6"><div class="stat-card"><span>Total omzet</span><strong><?= rupiah($summary['revenue']) ?></strong></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <section class="table-shell table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($transactions as $order): ?>
                        <tr>
                            <td><?= e($order['invoice_number']) ?></td>
                            <td><?= e($order['customer_name']) ?></td>
                            <td><span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span></td>
                            <td><?= rupiah($order['total_amount']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-card">
            <h2 class="h4 mb-3">Produk terlaris</h2>
            <?php foreach ($top_sellers as $seller): ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?= e($seller['name']) ?></span>
                    <strong><?= (int) $seller['sold'] ?></strong>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>
