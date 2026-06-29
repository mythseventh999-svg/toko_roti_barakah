<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-green rounded-pill px-4" href="<?= site_url('admin/produk/create') ?>">Tambah Produk</a>
</div>
<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img class="cart-thumb" src="<?= product_image($product) ?>" alt="<?= e($product['name']) ?>">
                            <div><strong><?= e($product['name']) ?></strong><br><small class="text-muted"><?= e($product['slug']) ?></small></div>
                        </div>
                    </td>
                    <td><?= e($product['category_name']) ?></td>
                    <td><?= rupiah($product['price']) ?></td>
                    <td><?= (int) $product['stock'] ?></td>
                    <td><span class="badge text-bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?> rounded-pill"><?= e($product['status']) ?></span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('admin/produk/edit/'.$product['id']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/produk/delete/'.$product['id']) ?>" data-confirm="Hapus produk ini?">
                            <?= csrf_input() ?>
                            <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
