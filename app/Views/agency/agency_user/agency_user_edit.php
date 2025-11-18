<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-pencil text-primary me-2"></i>
                    Edit User
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('agency/users/update/' . $user_data['id']) ?>" method="post" id="editUserForm">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label required-field">First Name</label>
                            <input type="text" 
                                   class="form-control <?= $validation->hasError('first_name') ? 'is-invalid' : '' ?>" 
                                   id="first_name" 
                                   name="first_name" 
                                   value="<?= old('first_name', $user_data['first_name']) ?>" 
                                   required>
                            <?php if ($validation->hasError('first_name')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('first_name') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label required-field">Last Name</label>
                            <input type="text" 
                                   class="form-control <?= $validation->hasError('last_name') ? 'is-invalid' : '' ?>" 
                                   id="last_name" 
                                   name="last_name" 
                                   value="<?= old('last_name', $user_data['last_name']) ?>" 
                                   required>
                            <?php if ($validation->hasError('last_name')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('last_name') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label required-field">Email Address</label>
                        <input type="email" 
                               class="form-control <?= $validation->hasError('email') ? 'is-invalid' : '' ?>" 
                               id="email" 
                               name="email" 
                               value="<?= old('email', $user_data['email']) ?>" 
                               required>
                        <?php if ($validation->hasError('email')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('email') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               class="form-control <?= $validation->hasError('password') ? 'is-invalid' : '' ?>" 
                               id="password" 
                               name="password">
                        <small class="text-muted">Leave blank to keep current password. Minimum 4 characters if changing.</small>
                        <?php if ($validation->hasError('password')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('password') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" 
                               class="form-control <?= $validation->hasError('phone') ? 'is-invalid' : '' ?>" 
                               id="phone" 
                               name="phone" 
                               value="<?= old('phone', $user_data['phone']) ?>">
                        <?php if ($validation->hasError('phone')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('phone') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_type" class="form-label required-field">User Type</label>
                            <select class="form-select <?= $validation->hasError('user_type') ? 'is-invalid' : '' ?>" 
                                    id="user_type" 
                                    name="user_type" 
                                    required>
                                <option value="">Select User Type</option>
                                <option value="admin" <?= old('user_type', $user_data['user_type']) == 'admin' ? 'selected' : '' ?>>Administrator</option>
                                <option value="doctor" <?= old('user_type', $user_data['user_type']) == 'doctor' ? 'selected' : '' ?>>Doctor</option>
                                <option value="pharmacist" <?= old('user_type', $user_data['user_type']) == 'pharmacist' ? 'selected' : '' ?>>Pharmacist</option>
                                <option value="management" <?= old('user_type', $user_data['user_type']) == 'management' ? 'selected' : '' ?>>Management</option>
                                <option value="staff" <?= old('user_type', $user_data['user_type']) == 'staff' ? 'selected' : '' ?>>Staff</option>
                            </select>
                            <?php if ($validation->hasError('user_type')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('user_type') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label required-field">Status</label>
                            <select class="form-select <?= $validation->hasError('status') ? 'is-invalid' : '' ?>" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="active" <?= old('status', $user_data['status']) == 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status', $user_data['status']) == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <?php if ($validation->hasError('status')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('status') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3" id="facility_field">
                        <label for="facility_id" class="form-label">
                            <span id="facility_label">Facility</span>
                            <span id="facility_required_indicator" class="text-danger">*</span>
                        </label>
                        <select class="form-select <?= $validation->hasError('facility_id') ? 'is-invalid' : '' ?>" 
                                id="facility_id" 
                                name="facility_id">
                            <option value="">Select Facility</option>
                            <?php if (!empty($facilities)): ?>
                                <?php foreach ($facilities as $facility): ?>
                                    <option value="<?= $facility['id'] ?>" <?= old('facility_id', $user_data['facility_id']) == $facility['id'] ? 'selected' : '' ?>>
                                        <?= esc($facility['name']) ?> (<?= esc($facility['facility_code']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted" id="facility_help_text">
                            All users except administrators and management must be attached to a facility.
                        </small>
                        <?php if ($validation->hasError('facility_id')): ?>
                            <div class="invalid-feedback">
                                <?= $validation->getError('facility_id') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>
                            <strong>User Type Descriptions:</strong><br>
                            <strong>Administrator:</strong> Full access to manage users, facilities, and settings (Facility optional)<br>
                            <strong>Doctor:</strong> View-only access to inventory (Requires facility assignment)<br>
                            <strong>Pharmacist:</strong> Manage orders and dispensary (Requires facility assignment)<br>
                            <strong>Management:</strong> View multi-facility reports and analytics (Facility optional)<br>
                            <strong>Staff:</strong> Limited data entry access (Requires facility assignment)
                        </small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('agency/users') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
$(document).ready(function() {
    // Function to toggle facility field based on user type
    function toggleFacilityField() {
        var userType = $('#user_type').val();
        var facilityFieldContainer = $('#facility_field');
        var facilityField = $('#facility_id');
        
        if (userType === 'admin' || userType === 'management') {
            // Hide facility field for admin and management
            facilityFieldContainer.hide();
            facilityField.removeAttr('required');
            facilityField.val(''); // Clear selection
        } else if (userType !== '') {
            // Show and require facility for other user types
            facilityFieldContainer.show();
            facilityField.attr('required', 'required');
        } else {
            // No user type selected - hide field
            facilityFieldContainer.hide();
            facilityField.removeAttr('required');
        }
    }
    
    // Initialize on page load
    toggleFacilityField();
    
    // Toggle when user type changes
    $('#user_type').on('change', function() {
        toggleFacilityField();
    });
});
</script>
<?php $this->endSection(); ?>

