<section class="admin-card">
    <form method="post" action="<?= $action ?>" enctype="multipart/form-data">
        <?= csrf_input() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Nama produk</label>
                <input class="form-control" type="text" name="name" id="name" value="<?= e(old('name', $product ? $product['name'] : '')) ?>" required>
                <?= form_error('name') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="slug">Slug</label>
                <input class="form-control" type="text" name="slug" id="slug" value="<?= e(old('slug', $product ? $product['slug'] : '')) ?>" placeholder="otomatis jika kosong">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category_id">Kategori</label>
                <select class="form-select" name="category_id" id="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <?php $selected = old('category_id', $product ? $product['category_id'] : '') == $category['id']; ?>
                        <option value="<?= (int) $category['id'] ?>" <?= $selected ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('category_id') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="price">Harga</label>
                <input class="form-control" type="number" name="price" id="price" value="<?= e(old('price', $product ? $product['price'] : '')) ?>" required>
                <?= form_error('price') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="stock">Stok</label>
                <input class="form-control" type="number" name="stock" id="stock" value="<?= e(old('stock', $product ? $product['stock'] : '')) ?>" required>
                <?= form_error('stock') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" name="status" id="status">
                    <?php foreach (array('active', 'inactive') as $status): ?>
                        <option value="<?= $status ?>" <?= old('status', $product ? $product['status'] : 'active') === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image">Gambar produk</label>
                <input class="form-control" type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control" name="description" id="description" rows="4"><?= e(old('description', $product ? $product['description'] : '')) ?></textarea>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_best_seller" id="is_best_seller" value="1" <?= old('is_best_seller', $product ? $product['is_best_seller'] : 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_best_seller">Tandai sebagai best seller</label>
                </div>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-green rounded-pill px-4" type="submit">Simpan</button>
                <a class="btn btn-outline-dark rounded-pill px-4" href="<?= site_url('admin/produk') ?>">Batal</a>
            </div>
        </div>
    </form>
</section>
