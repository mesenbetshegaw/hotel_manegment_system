<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Change Password</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Update Your Password</h5>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <form action="<?= base_url('settings/update-password') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control <?= session('errors.current_password') ? 'is-invalid' : '' ?>" 
                               id="current_password" name="current_password" required>
                        <?php if(session('errors.current_password')): ?>
                            <div class="invalid-feedback"><?= session('errors.current_password') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control <?= session('errors.new_password') ? 'is-invalid' : '' ?>" 
                               id="new_password" name="new_password" required>
                        <?php if(session('errors.new_password')): ?>
                            <div class="invalid-feedback"><?= session('errors.new_password') ?></div>
                        <?php endif; ?>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control <?= session('errors.confirm_password') ? 'is-invalid' : '' ?>" 
                               id="confirm_password" name="confirm_password" required>
                        <?php if(session('errors.confirm_password')): ?>
                            <div class="invalid-feedback"><?= session('errors.confirm_password') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Change Password</button>
                    <a href="<?= base_url('settings/profile') ?>" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Password Tips</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Use at least 6 characters</li>
                    <li>Mix uppercase and lowercase letters</li>
                    <li>Include numbers and special characters</li>
                    <li>Avoid common words or phrases</li>
                    <li>Don't reuse passwords from other sites</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>