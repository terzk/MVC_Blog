<h2>Create a New Post</h2>

<form action="index.php?action=post_store" method="POST" class="shadow p-4 bg-light rounded">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

    <div class="mb-3">
        <label for="title" class="form-label">Post Title</label>
        <input type="text" name="title" id="title" class="form-control" placeholder="Your title" required>
    </div>

    <div class="mb-3">
        
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">-- Choose a Category --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        
        <textarea name="content" id="content" rows="6" class="form-control" placeholder="Write here..." required></textarea>
    </div>

    <button type="submit" class="btn btn-success">Publish</button>
    <a href="index.php?action=home" class="btn btn-secondary">Cancel</a>
</form>