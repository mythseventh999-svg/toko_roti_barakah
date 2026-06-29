<section class="admin-card">
    <form method="post" action="<?= $action ?>">
        <?= csrf_input() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control" type="text" name="name" id="name" value="<?= e(old('name', $user ? $user['name'] : '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" name="email" id="email" value="<?= e(old('email', $user ? $user['email'] : '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Password <?= $user ? '(kosongkan jika tidak diubah)' : '' ?></label>
                <input class="form-control" type="password" name="password" id="password" <?= $user ? '' : 'required' ?>>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" name="role" id="role">
                    <?php foreach (array('admin', 'kasir', 'pelanggan') as $role): ?>
                        <option value="<?= $role ?>" <?= old('role', $user ? $user['role'] : 'pelanggan') === $role ? 'selected' : '' ?>><?= $role ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" name="status" id="status">
                    <?php foreach (array('active', 'inactive') as $status): ?>
                        <option value="<?= $status ?>" <?= old('status', $user ? $user['status'] : 'active') === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone">Nomor HP</label>
                <input class="form-control" type="text" name="phone" id="phone" value="<?= e(old('phone', $user ? $user['phone'] : '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="address">Alamat</label>
                <input class="form-control" type="text" name="address" id="address" value="<?= e(old('address', $user ? $user['address'] : '')) ?>">
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-green rounded-pill px-4" type="submit">Simpan</button>
                <a class="btn btn-outline-dark rounded-pill px-4" href="<?= site_url('admin/user') ?>">Batal</a>
            </div>
        </div>
    </form>
</section>
