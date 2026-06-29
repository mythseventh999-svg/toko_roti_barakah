<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-green rounded-pill px-4" href="<?= site_url('admin/kategori/create') ?>">Tambah Kategori</a>
</div>
<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><strong><?= e($category['name']) ?></strong></td>
                    <td><?= e($category['slug']) ?></td>
                    <td><?= e($category['description']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('admin/kategori/edit/'.$category['id']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/kategori/delete/'.$category['id']) ?>" data-confirm="Hapus kategori ini?">
                            <?= csrf_input() ?>
                            <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
