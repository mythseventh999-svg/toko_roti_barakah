<section class="page-hero">
    <div class="container">
        <span class="section-kicker">Notifikasi</span>
        <h1 class="section-title mt-2 mb-0">Update pesanan</h1>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-3">
            <?php foreach ($notifications as $notification): ?>
                <div class="col-12">
                    <div class="order-panel d-flex flex-wrap justify-content-between gap-3 align-items-center">
                        <div>
                            <span class="badge <?= $notification['is_read'] ? 'text-bg-light' : 'text-bg-success' ?> rounded-pill mb-2"><?= $notification['is_read'] ? 'Dibaca' : 'Baru' ?></span>
                            <h2 class="h5 mb-1"><?= e($notification['title']) ?></h2>
                            <p class="text-muted mb-0"><?= e($notification['message']) ?></p>
                        </div>
                        <form method="post" action="<?= site_url('notifikasi/read/'.$notification['id']) ?>">
                            <?= csrf_input() ?>
                            <button class="btn btn-outline-dark rounded-pill" type="submit">Tandai Dibaca</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($notifications)): ?>
                <div class="col-12"><div class="order-panel text-center">Belum ada notifikasi.</div></div>
            <?php endif; ?>
        </div>
    </div>
</section>
