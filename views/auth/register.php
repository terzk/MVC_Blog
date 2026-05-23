<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0 py-1">Create an Account</h4>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=register_post" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Username</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Your name or pseudo" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="example@domain.com" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Choose a strong password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 py-2">Register</button>
                </form>
                <div class="mt-3 text-center">
                    <p class="mb-0 text-muted">Already registered? <a href="index.php?action=login" class="text-success fw-bold">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>