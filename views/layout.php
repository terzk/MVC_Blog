<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizja Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-dark { background-color: #1e1b4b !important; }
        .btn-primary { background-color: #4f46e5; border-color: #4f46e5; }
        .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
        .btn-success { background-color: #0d9488; border-color: #0d9488; } 
        .btn-success:hover { background-color: #0f766e; border-color: #0f766e; }
        .card { border: none; border-radius: 12px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-3px); }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?action=home">🇵🇱 VIZJA BLOG</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center">
                    <a class="nav-link" href="index.php?action=home">Home</a>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a class="nav-link btn btn-sm btn-outline-success mx-2 text-white px-3" href="index.php?action=post_add">+ New Post</a>
                        <span class="navbar-text mx-2 text-info">Welcome, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                        <a class="nav-link btn btn-sm btn-outline-danger text-white px-2 ms-2" href="index.php?action=logout">Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="index.php?action=login">Login</a>
                        <a class="nav-link bg-success text-white rounded px-3 ms-2" href="index.php?action=register">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars($_SESSION['flash_success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <?= htmlspecialchars($_SESSION['flash_error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <main class="bg-white p-4 rounded shadow-sm min-vh-50">
            <?= $content ?>
        </main>
        
    </div>

    <footer class="text-center text-muted py-4 mt-5 border-top bg-white">
        <p class="mb-0">&copy; <?= date('Y') ?> - VIZJA University</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>