<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="news-heading h2 mb-1">Manage Articles</h1>
            <p class="text-secondary small mb-0">Logged in as <?= esc(session()->get('username')) ?></p>
        </div>
        <a href="<?= site_url('admin/articles/new') ?>" class="btn btn-dark">
            <i class="bi bi-plus-lg me-1"></i>Add New Article
        </a>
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

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($articles)): ?>
                        <?php foreach ($articles as $row): ?>
                            <tr>
                                <td><?= (int) $row['id'] ?></td>
                                <td class="fw-semibold"><?= esc($row['title']) ?></td>
                                <td><span class="badge bg-primary"><?= esc(ucfirst($row['category'])) ?></span></td>
                                <td>
                                    <?php if ($row['status'] === 'published'): ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= esc($row['created_at']) ?></td>
                                <td class="text-end">
                                    <?php if ($row['status'] === 'published'): ?>
                                        <a href="<?= site_url('article/' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-primary">View</a>
                                    <?php endif; ?>
                                    <a href="<?= site_url('admin/articles/edit/' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                    <form action="<?= site_url('admin/articles/delete/' . (int) $row['id']) ?>" method="POST" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this article?');">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">
                                No articles found. Click Add New Article to create one.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
