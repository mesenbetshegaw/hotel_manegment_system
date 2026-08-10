<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Profile</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <form action="<?= base_url('settings/update-profile') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control <?= session('errors.full_name') ? 'is-invalid' : '' ?>" 
                               id="full_name" name="full_name" value="<?= old('full_name', $user['full_name'] ?? '') ?>" required>
                        <?php if(session('errors.full_name')): ?>
                            <div class="invalid-feedback"><?= session('errors.full_name') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>" 
                               id="username" name="username" value="<?= old('username', $user['username'] ?? '') ?>" required>
                        <?php if(session('errors.username')): ?>
                            <div class="invalid-feedback"><?= session('errors.username') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                               id="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>" required>
                        <?php if(session('errors.email')): ?>
                            <div class="invalid-feedback"><?= session('errors.email') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?= ucfirst($user['role'] ?? 'staff') ?>" readonly disabled>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                    <a href="<?= base_url('settings/change-password') ?>" class="btn btn-warning">Change Password</a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Account Info</h5>
            </div>
            <div class="card-body">
                <p><strong>Member since:</strong><br><?= date('F d, Y', strtotime($user['created_at'] ?? date('Y-m-d'))) ?></p>
                <p><strong>Last updated:</strong><br><?= date('F d, Y', strtotime($user['updated_at'] ?? date('Y-m-d'))) ?></p>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>