<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$totalCount     = count($articles);
$publishedCount = count(array_filter($articles, static fn ($a) => ($a['status'] ?? '') === 'published'));
$draftCount     = $totalCount - $publishedCount;
?>
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">Newsroom Desk</span>
            <h1 class="pw-serif h2 fw-bold mb-1">Manage Dispatches</h1>
            <p class="text-secondary small mb-0">Reporter: <strong><?= esc(session()->get('username')) ?></strong></p>
        </div>
        <a href="<?= site_url('admin/articles/new') ?>" class="btn pw-btn-accent px-3">
            <i class="bi bi-plus-lg me-1"></i>New Dispatch
        </a>
    </div>

    <!-- Summary Stats Strip -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="pw-stat-box">
                <div class="pw-mono text-muted">TOTAL STORIES</div>
                <div class="pw-serif h3 fw-bold mb-0"><?= $totalCount ?></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="pw-stat-box">
                <div class="pw-mono text-success">PUBLISHED</div>
                <div class="pw-serif h3 fw-bold mb-0 text-success"><?= $publishedCount ?></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="pw-stat-box">
                <div class="pw-mono text-secondary">DRAFTS</div>
                <div class="pw-serif h3 fw-bold mb-0 text-secondary"><?= $draftCount ?></div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success py-2 small">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="pw-article-shell overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: var(--pw-ink); color: #fff;">
                    <tr>
                        <th class="ps-4">Story</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($articles)): ?>
                        <?php foreach ($articles as $row): ?>
                            <?php
                            $thumb    = article_image_url($row['image'] ?? null);
                            $catSlug  = strtolower(trim((string) $row['category']));
                            $catClass = 'cat-' . preg_replace('/[^a-z]/', '', $catSlug);
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if ($thumb !== ''): ?>
                                            <img src="<?= esc($thumb) ?>" alt="" class="pw-admin-thumb">
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?= esc($row['title']) ?></div>
                                            <div class="pw-mono text-muted">#<?= (int) $row['id'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="pw-cat-pill <?= esc($catClass) ?>"><?= esc(ucfirst($catSlug)) ?></span>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'published'): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i>Published
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                                            <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i>Draft
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="pw-mono text-muted"><?= esc(date('M j, Y', strtotime($row['created_at']))) ?></td>
                                <td class="text-end pe-4">
                                    <?php if ($row['status'] === 'published'): ?>
                                        <a href="<?= site_url('article/' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= site_url('admin/articles/edit/' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                    <form action="<?= site_url('admin/articles/delete/' . (int) $row['id']) ?>" method="POST" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this article?');">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                No dispatches yet. Click <strong>New Dispatch</strong> to publish your first story.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
