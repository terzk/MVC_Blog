<div class="mb-4">
    <span class="badge bg-secondary mb-2"><?= isset($post['category_name']) ? htmlspecialchars($post['category_name']) : 'General' ?></span>
    
    <h1 class="display-5 fw-bold"><?= htmlspecialchars($post['title']) ?></h1>
    <p class="text-muted">
        Published by <strong><?= htmlspecialchars($post['author_name']) ?></strong> 
        on <?= date('M d, Y \a\t H:i', strtotime($post['created_at'])) ?>
    </p>
    <hr>
    
    <div class="lead mb-4" style="white-space: pre-line;">
        <?= htmlspecialchars($post['content']) ?>
    </div>
    
    <hr>
    
    <div class="d-flex justify-content-between align-items-center">
        <a href="index.php?action=home" class="btn btn-secondary">← Home</a>
        
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
            <div class="d-flex align-items-center">
                <a href="index.php?action=post_edit&id=<?= $post['id'] ?>" class="btn btn-warning me-2">Edit</a>
                
                <form action="index.php?action=post_delete" method="POST" onsubmit="return confirm('Are you sure? The post will be definitely deleted.');">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="id" value="<?= $post['id'] ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>