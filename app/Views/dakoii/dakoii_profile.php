<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="row">
    <div class="col-md-4">
        <!-- Profile Avatar Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center py-5">
                <div class="user-avatar-large">
                    <?= strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)) ?>
                </div>
                <h4 class="mb-1"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></h4>
                <p class="text-muted mb-0">@<?= esc($user['username']) ?></p>
                <span class="badge <?= $user['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?> mt-2">
                    <?= ucfirst($user['status']) ?>
                </span>
            </div>
        </div>

        <!-- Account Info Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle text-primary me-2"></i>
                    Account Information
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="info-label">Last Login</div>
                    <div>
                        <?php if ($user['last_login']): ?>
                            <i class="bi bi-clock me-1"></i>
                            <?= date('F d, Y h:i A', strtotime($user['last_login'])) ?>
                        <?php else: ?>
                            <span class="text-muted">Never</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="info-label">Member Since</div>
                    <div>
                        <i class="bi bi-calendar-plus me-1"></i>
                        <?= date('F d, Y', strtotime($user['created_at'])) ?>
                    </div>
                </div>
                <div>
                    <div class="info-label">Last Updated</div>
                    <div>
                        <i class="bi bi-calendar-check me-1"></i>
                        <?= date('F d, Y', strtotime($user['updated_at'])) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Edit Profile Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Edit Profile
                </h5>
            </div>
            <div class="card-body">
                <form id="profileForm">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= esc($user['username']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= esc($user['email']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="<?= esc($user['first_name']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="<?= esc($user['last_name']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?= esc($user['phone']) ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i> Update Profile
                        </button>
                        <a href="<?= base_url('dakoii/dashboard') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // Form submission
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: '<?= base_url('dakoii/profile/update') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    if (response.errors) {
                        // Display validation errors
                        $.each(response.errors, function(field, error) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field).next('.invalid-feedback').text(error);
                        });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Failed to update profile'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating your profile'
                });
            }
        });
    });
</script>
<?php $this->endSection(); ?>
