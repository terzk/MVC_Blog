<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-primary text-white"><h4>Login</h4></div>
            <div class="card-body p-4">
                <form action="index.php?action=login_post" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                </form>
                <div class="mt-3 text-center">
                    <p class="mb-0 text-muted">Don't have an account? <a href="index.php?action=register" class="text-primary fw-bold">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>