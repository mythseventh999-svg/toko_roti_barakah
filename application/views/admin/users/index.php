<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-green rounded-pill px-4" href="<?= site_url('admin/user/create') ?>">Tambah User</a>
</div>
<section class="table-shell table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?= e($user['name']) ?></strong></td>
                    <td><?= e($user['email']) ?></td>
                    <td><span class="badge text-bg-dark rounded-pill"><?= e($user['role']) ?></span></td>
                    <td><span class="badge text-bg-<?= $user['status'] === 'active' ? 'success' : 'secondary' ?> rounded-pill"><?= e($user['status']) ?></span></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-dark rounded-pill" href="<?= site_url('admin/user/edit/'.$user['id']) ?>">Edit</a>
                        <form class="d-inline" method="post" action="<?= site_url('admin/user/delete/'.$user['id']) ?>" data-confirm="Hapus user ini?">
                            <?= csrf_input() ?>
                            <button class="btn btn-sm btn-outline-danger rounded-pill" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
