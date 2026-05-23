<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Latest Posts</h1>
</div>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">No posts have been published yet. Write one !</div>
<?php else: ?>
    <div class="row">
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start"><?= htmlspecialchars($post['category_name']) ?></span>
                        <h4 class="card-title"><?= htmlspecialchars($post['title']) ?></h4>
                        <p class="text-muted small">By <?= htmlspecialchars($post['author_name']) ?> on <?= date('M d, Y', strtotime($post['created_at'])) ?></p>
                        <p class="card-text flex-grow-1">
                            <?= htmlspecialchars(substr($post['content'], 0, 150)) ?>...
                        </p>
                        <a href="index.php?action=post_show&id=<?= $post['id'] ?>" class="btn btn-outline-primary mt-auto">Read it</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>