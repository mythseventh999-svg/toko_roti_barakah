<form class="admin-card mb-3" method="get" action="<?= site_url(uri_string()) ?>">
    <div class="row g-3 align-items-end">
        <div class="col-lg-4">
            <label class="form-label" for="q">Cari invoice/pelanggan</label>
            <input class="form-control" type="search" name="q" id="q" value="<?= e($filters['search']) ?>">
        </div>
        <div class="col-lg-3">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" name="status" id="status">
                <option value="">Semua</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $filters['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-3">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input class="form-control" type="date" name="tanggal" id="tanggal" value="<?= e($filters['date']) ?>">
        </div>
        <div class="col-lg-2"><button class="btn btn-green rounded-pill w-100" type="submit">Filter</button></div>
    </div>
</form>

<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Invoice</th><th>Pelanggan</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= e($order['invoice_number']) ?></strong></td>
                    <td><?= e($order['customer_name']) ?></td>
                    <td><?= tanggal_indo($order['created_at']) ?></td>
                    <td><span class="badge text-bg-<?= status_badge_class($order['status']) ?> rounded-pill"><?= e($order['status']) ?></span></td>
                    <td><?= rupiah($order['total_amount']) ?></td>
                    <td><a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url((current_user('role') === 'kasir' ? 'kasir/pesanan/' : 'admin/pesanan/').$order['id']) ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
