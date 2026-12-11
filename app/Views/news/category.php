<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <div class="pw-article-shell p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">Section Desk</span>
                <h1 class="pw-serif h2 fw-bold mb-1"><?= esc($heading) ?></h1>
                <p class="text-secondary small mb-0"><?= count($articles) ?> published dispatch(es)</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('category') ?>" class="btn btn-sm <?= $category === '' ? 'pw-btn-accent' : 'btn-outline-secondary' ?>">All</a>
                <a href="<?= site_url('category/world') ?>" class="btn btn-sm <?= $category === 'world' ? 'pw-btn-accent' : 'btn-outline-secondary' ?>">World</a>
                <a href="<?= site_url('category/tech') ?>" class="btn btn-sm <?= $category === 'tech' ? 'pw-btn-accent' : 'btn-outline-secondary' ?>">Tech</a>
                <a href="<?= site_url('category/sports') ?>" class="btn btn-sm <?= $category === 'sports' ? 'pw-btn-accent' : 'btn-outline-secondary' ?>">Sports</a>
                <a href="<?= site_url('category/environment') ?>" class="btn btn-sm <?= $category === 'environment' ? 'pw-btn-accent' : 'btn-outline-secondary' ?>">Environment</a>
            </div>
        </div>
    </div>

    <?php if (!empty($articles)): ?>
        <div class="row g-4">
            <?php foreach ($articles as $row): ?>
                <?= view('news/_article_card', ['article' => $row, 'colClass' => 'col-md-6 col-lg-4']) ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="pw-article-shell text-center p-5">
            <h2 class="pw-serif h5">No dispatches found in this section</h2>
            <a href="<?= site_url('/') ?>" class="btn btn-dark btn-sm mt-2">Return to Front Page</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
