<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-person text-primary me-2"></i>
                        User Details
                    </h5>
                    <div>
                        <a href="<?= base_url('agency/users/edit/' . $user_data['id']) ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem; background: linear-gradient(135deg, #2c5f8d, #4a90c2);">
                            <?= strtoupper(substr($user_data['first_name'], 0, 1)) ?>
                        </div>
                        <h4><?= esc($user_data['first_name']) ?> <?= esc($user_data['last_name']) ?></h4>
                        <?php
                        $badgeClass = '';
                        switch($user_data['user_type']) {
                            case 'admin':
                                $badgeClass = 'bg-danger';
                                break;
                            case 'doctor':
                                $badgeClass = 'bg-primary';
                                break;
                            case 'pharmacist':
                                $badgeClass = 'bg-success';
                                break;
                            case 'management':
                                $badgeClass = 'bg-warning text-dark';
                                break;
                            case 'staff':
                                $badgeClass = 'bg-info';
                                break;
                            default:
                                $badgeClass = 'bg-secondary';
                        }
                        ?>
                        <span class="badge <?= $badgeClass ?> mb-2">
                            <?= ucfirst(esc($user_data['user_type'])) ?>
                        </span>
                        <?php if ($user_data['status'] == 'active'): ?>
                            <span class="badge bg-success">Active</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inactive</span>
                        <?php endif; ?>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Email Address</p>
                        <p class="fw-bold"><?= esc($user_data['email']) ?></p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="info-label">Phone Number</p>
                        <p class="fw-bold"><?= esc($user_data['phone'] ?? 'Not provided') ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">User Type</p>
                        <p class="fw-bold"><?= ucfirst(esc($user_data['user_type'])) ?></p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="info-label">Status</p>
                        <p class="fw-bold"><?= ucfirst(esc($user_data['status'])) ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Assigned Facility</p>
                        <?php if (!empty($user_data['facility_name'])): ?>
                            <p class="fw-bold"><?= esc($user_data['facility_name']) ?></p>
                        <?php else: ?>
                            <p class="fw-bold text-muted">Not assigned to any facility</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Created At</p>
                        <p class="fw-bold"><?= date('F d, Y \a\t h:i A', strtotime($user_data['created_at'])) ?></p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="info-label">Last Updated</p>
                        <p class="fw-bold"><?= date('F d, Y \a\t h:i A', strtotime($user_data['updated_at'])) ?></p>
                    </div>
                </div>

                <?php if (!empty($user_data['last_login'])): ?>
                <div class="row">
                    <div class="col-12 mb-3">
                        <p class="info-label">Last Login</p>
                        <p class="fw-bold"><?= date('F d, Y \a\t h:i A', strtotime($user_data['last_login'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <hr>

                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle me-2"></i>User Type Information</h6>
                    <?php
                    $typeInfo = '';
                    switch($user_data['user_type']) {
                        case 'admin':
                            $typeInfo = 'Administrator has full access to manage users, facilities, and settings within the agency.';
                            break;
                        case 'doctor':
                            $typeInfo = 'Doctor has view-only access to inventory of linked facilities.';
                            break;
                        case 'pharmacist':
                            $typeInfo = 'Pharmacist can manage orders and dispensary operations.';
                            break;
                        case 'management':
                            $typeInfo = 'Management can view multi-facility reports and analytics.';
                            break;
                        case 'staff':
                            $typeInfo = 'Staff has limited data entry access.';
                            break;
                    }
                    ?>
                    <small><?= $typeInfo ?></small>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= base_url('agency/users') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Users
                    </a>
                    <div>
                        <a href="<?= base_url('agency/users/edit/' . $user_data['id']) ?>" class="btn btn-primary">
                            <i class="bi bi-pencil me-2"></i>Edit User
                        </a>
                        <button onclick="deleteUser(<?= $user_data['id'] ?>)" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Delete User
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
function deleteUser(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! This will delete the user permanently.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('agency/users/delete/') ?>' + id,
                type: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = '<?= base_url('agency/users') ?>';
                        });
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                    // Refresh CSRF token after request
                    refreshCSRFToken();
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete user', 'error');
                    // Refresh CSRF token after request
                    refreshCSRFToken();
                }
            });
        }
    });
}
</script>
<?php $this->endSection(); ?>

