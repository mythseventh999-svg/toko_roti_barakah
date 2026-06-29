<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= e($order['invoice_number']) ?></td>
                    <td><?= e($order['customer_name']) ?></td>
                    <td><?= tanggal_indo($order['created_at']) ?></td>
                    <td><span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span></td>
                    <td><?= rupiah($order['total_amount']) ?></td>
                    <td><a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('kasir/invoice/'.$order['id']) ?>">Invoice</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
