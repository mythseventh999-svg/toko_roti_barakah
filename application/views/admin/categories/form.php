<section class="admin-card">
    <form method="post" action="<?= $action ?>">
        <?= csrf_input() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Nama kategori</label>
                <input class="form-control" type="text" name="name" id="name" value="<?= e(old('name', $category ? $category['name'] : '')) ?>" required>
                <?= form_error('name') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" type="text" name="slug" id="slug" value="<?= e(old('slug', $category ? $category['slug'] : '')) ?>" required>
                <?= form_error('slug') ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control" name="description" id="description" rows="4"><?= e(old('description', $category ? $category['description'] : '')) ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-green rounded-pill px-4" type="submit">Simpan</button>
                <a class="btn btn-outline-dark rounded-pill px-4" href="<?= site_url('admin/kategori') ?>">Batal</a>
            </div>
        </div>
    </form>
</section>
