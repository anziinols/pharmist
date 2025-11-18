<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <!-- Change Password Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock text-primary me-2"></i>
                    Change Password
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Your password must be at least 4 characters long. For better security, use a mix of letters, numbers, and special characters.
                </div>

                <form id="changePasswordForm">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                <i class="bi bi-eye" id="current_password_icon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                <i class="bi bi-eye" id="new_password_icon"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="password_strength"></div>
                        <small class="text-muted">Minimum 4 characters</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                <i class="bi bi-eye" id="confirm_password_icon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-shield-check me-2"></i> Change Password
                        </button>
                        <a href="<?= base_url('dakoii/dashboard') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Tips Card -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0">
                    <i class="bi bi-shield-check text-success me-2"></i>
                    Security Tips
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li class="mb-2">Use a unique password that you don't use for other accounts</li>
                    <li class="mb-2">Include uppercase and lowercase letters, numbers, and symbols</li>
                    <li class="mb-2">Avoid using personal information in your password</li>
                    <li class="mb-2">Change your password regularly (every 3-6 months)</li>
                    <li>Never share your password with anyone</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // Toggle password visibility
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '_icon');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    // Password strength indicator
    $('#new_password').on('keyup', function() {
        const password = $(this).val();
        const strengthBar = $('#password_strength');
        
        let strength = 0;
        if (password.length >= 4) strength++;
        if (password.match(/[a-z]/)) strength++;
        if (password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        strengthBar.removeClass();
        strengthBar.addClass('password-strength');
        
        if (password.length === 0) {
            strengthBar.css('width', '0%');
        } else if (strength <= 2) {
            strengthBar.css({'width': '33%', 'background-color': '#dc3545'});
        } else if (strength <= 3) {
            strengthBar.css({'width': '66%', 'background-color': '#ffc107'});
        } else {
            strengthBar.css({'width': '100%', 'background-color': '#28a745'});
        }
    });

    // Form submission
    $('#changePasswordForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: '<?= base_url('dakoii/settings/change-password') ?>',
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
                        // Clear form
                        $('#changePasswordForm')[0].reset();
                        $('#password_strength').css('width', '0%');
                    });
                } else {
                    if (response.errors) {
                        // Display validation errors
                        $.each(response.errors, function(field, error) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field).parent().next('.invalid-feedback').text(error);
                        });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Failed to change password'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while changing your password'
                });
            }
        });
    });
</script>
<?php $this->endSection(); ?>
