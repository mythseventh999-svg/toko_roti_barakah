<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><span>Pesanan masuk</span><strong><?= (int) $incoming_orders ?></strong></div></div>
    <div class="col-md-3"><div class="stat-card"><span>Diproses</span><strong><?= (int) $processed_orders ?></strong></div></div>
    <div class="col-md-3"><div class="stat-card"><span>Selesai hari ini</span><strong><?= (int) $completed_today ?></strong></div></div>
    <div class="col-md-3"><div class="stat-card"><span>Transaksi hari ini</span><strong><?= (int) $transactions_today ?></strong></div></div>
</div>
<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Status</th><th>Total</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= e($order['invoice_number']) ?></td>
                    <td><?= e($order['customer_name']) ?></td>
                    <td><span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span></td>
                    <td><?= rupiah($order['total_amount']) ?></td>
                    <td><a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('kasir/pesanan/'.$order['id']) ?>">Proses</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
