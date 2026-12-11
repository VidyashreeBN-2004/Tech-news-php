<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="pw-article-shell p-4 sticky-lg-top" style="top: 4.5rem;">
                <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">Archive Tools</span>
                <h2 class="pw-serif h5 fw-bold mb-3">Refine Results</h2>
                <form action="<?= site_url('search') ?>" method="GET">
                    <div class="mb-3">
                        <label for="q" class="form-label small fw-semibold">Keyword</label>
                        <input type="search" id="q" name="q" class="form-control form-control-sm" placeholder="Search headlines..." value="<?= esc($q) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Sections</label>
                        <?php foreach (\App\Models\ArticleModel::CATEGORIES as $cat): ?>
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="category[]"
                                       value="<?= esc($cat) ?>"
                                       id="cat-<?= esc($cat) ?>"
                                       <?= in_array($cat, $selectedCategories, true) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="cat-<?= esc($cat) ?>">
                                    <?= esc(ucfirst($cat)) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Order By</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort-latest" value="latest" <?= $sort === 'latest' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="sort-latest">Newest First</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort-title" value="title" <?= $sort === 'title' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="sort-title">Title (A&ndash;Z)</label>
                        </div>
                    </div>

                    <button type="submit" class="btn pw-btn-accent w-100 btn-sm mb-2">Apply Filters</button>
                    <a href="<?= site_url('search') ?>" class="btn btn-outline-secondary w-100 btn-sm">Clear All</a>
                </form>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="pw-section-head d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">TechSphere Archive</span>
                    <h1 class="pw-serif h3 fw-bold mb-0">
                        <?= $q !== '' ? 'Search Results for "' . esc($q) . '"' : 'All Published Dispatches' ?>
                    </h1>
                </div>
                <span class="pw-mono text-muted"><?= count($articles) ?> result(s)</span>
            </div>

            <?php if (!empty($articles)): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($articles as $row): ?>
                        <?php
                        $img      = article_image_url($row['image'] ?? null);
                        $catSlug  = strtolower(trim((string) $row['category']));
                        $catClass = 'cat-' . preg_replace('/[^a-z]/', '', $catSlug);
                        ?>
                        <article class="pw-list-card">
                            <div class="row g-0 align-items-stretch">
                                <?php if ($img !== ''): ?>
                                    <div class="col-md-4">
                                        <img src="<?= esc($img) ?>" alt="<?= esc($row['title']) ?>" class="pw-list-thumb">
                                    </div>
                                <?php endif; ?>
                                <div class="<?= $img !== '' ? 'col-md-8' : 'col-12' ?> p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                            <a href="<?= site_url('category/' . urlencode($catSlug)) ?>" class="pw-cat-pill <?= esc($catClass) ?>">
                                                <?= esc(ucfirst($catSlug)) ?>
                                            </a>
                                            <span class="pw-mono text-muted">
                                                <?= esc(date('M j, Y', strtotime($row['created_at']))) ?>
                                            </span>
                                        </div>
                                        <h2 class="pw-serif h5 fw-bold mb-2">
                                            <a href="<?= site_url('article/' . (int) $row['id']) ?>" class="text-dark text-decoration-none">
                                                <?= esc($row['title']) ?>
                                            </a>
                                        </h2>
                                        <p class="text-secondary small mb-3"><?= esc($row['summary']) ?></p>
                                    </div>
                                    <div>
                                        <a href="<?= site_url('article/' . (int) $row['id']) ?>" class="btn btn-sm btn-dark">
                                            Read Story <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="pw-article-shell text-center p-5">
                    <h2 class="pw-serif h5">No matching stories found</h2>
                    <p class="text-secondary small mb-0">Try another keyword or clear your section filters.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
