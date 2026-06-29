<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-2"><div class="stat-card"><span>Total produk</span><strong><?= (int) $total_products ?></strong></div></div>
    <div class="col-sm-6 col-xl-2"><div class="stat-card"><span>Pesanan hari ini</span><strong><?= (int) $total_orders_today ?></strong></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><span>Omzet hari ini</span><strong><?= rupiah($revenue_today) ?></strong></div></div>
    <div class="col-sm-6 col-xl-2"><div class="stat-card"><span>Pelanggan</span><strong><?= (int) $total_customers ?></strong></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><span>Pending</span><strong><?= (int) $pending_orders ?></strong></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <section class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">Grafik penjualan 7 hari</h2>
                <span class="badge badge-soft rounded-pill">MySQL data</span>
            </div>
            <?php $max = max(array_map(function ($row) { return (float) $row['total']; }, $daily_revenue)); ?>
            <div class="chart-bars">
                <?php foreach ($daily_revenue as $row): ?>
                    <?php $height = $max > 0 ? max(12, ((float) $row['total'] / $max) * 100) : 12; ?>
                    <div class="chart-bar" style="height: <?= $height ?>%;"><span><?= date('d/m', strtotime($row['date'])) ?></span></div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="admin-card h-100">
            <h2 class="h4 mb-3">Stok hampir habis</h2>
            <?php foreach ($low_stock as $product): ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?= e($product['name']) ?></span>
                    <strong><?= (int) $product['stock'] ?></strong>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <section class="table-shell table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    <?php foreach ($latest_orders as $order): ?>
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
    <div class="col-xl-5">
        <section class="admin-card">
            <h2 class="h4 mb-3">Produk terlaris</h2>
            <?php foreach ($top_sellers as $seller): ?>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><?= e($seller['name']) ?></span>
                    <strong><?= (int) $seller['sold'] ?> terjual</strong>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>
