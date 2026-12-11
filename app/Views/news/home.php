<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <?php if (!empty($featured)): ?>
        <?php $featImg = article_image_url($featured['image'] ?? null); ?>
        <div class="card news-card border-0 shadow-sm mb-5">
            <div class="row g-0 align-items-center">
                <?php if ($featImg !== ''): ?>
                    <div class="col-lg-6">
                        <img src="<?= esc($featImg) ?>"
                             alt="<?= esc($featured['title']) ?>"
                             class="hero-img">
                    </div>
                <?php endif; ?>
                <div class="<?= $featImg !== '' ? 'col-lg-6' : 'col-12' ?> p-4 p-md-5">
                    <span class="badge bg-danger mb-2">FEATURED STORY</span>
                    <a href="<?= site_url('category/' . urlencode(strtolower($featured['category']))) ?>" class="badge bg-secondary text-decoration-none mb-2">
                        <?= esc(ucfirst($featured['category'])) ?>
                    </a>

                    <h1 class="news-heading display-6 fw-bold mb-3">
                        <?= esc($featured['title']) ?>
                    </h1>

                    <p class="text-secondary mb-3">
                        <?= esc($featured['summary']) ?>
                    </p>

                    <p class="text-muted small mb-4">
                        <i class="bi bi-calendar3 me-1"></i><?= esc(date('M j, Y', strtotime($featured['created_at']))) ?>
                    </p>

                    <a href="<?= site_url('article/' . (int) $featured['id']) ?>" class="btn btn-dark px-4">
                        Read Full Story <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-light border text-center p-5 mb-4">
            <h2 class="news-heading h4">No published news articles yet</h2>
            <p class="text-secondary mb-0">Log in as a reporter to publish your first article.</p>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="news-heading h3 mb-0">Latest News</h2>
        <a href="<?= site_url('search') ?>" class="btn btn-sm btn-outline-dark">View All</a>
    </div>

    <?php if (!empty($latest)): ?>
        <div class="row g-4">
            <?php foreach ($latest as $row): ?>
                <?= view('news/_article_card', ['article' => $row, 'colClass' => 'col-md-6 col-lg-4']) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
