<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill text-primary me-2"></i>
                    Users Management
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('agency/users/create') ?>" class="btn btn-primary">
                    <i class="bi bi-person-plus me-2"></i>Add New User
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($users)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0">No users found. Click the button above to add one.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Type</th>
                            <th>Facility</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user_item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2" style="width: 32px; height: 32px; font-size: 0.85rem; background: linear-gradient(135deg, #2c5f8d, #4a90c2);">
                                            <?= strtoupper(substr($user_item['first_name'], 0, 1)) ?>
                                        </div>
                                        <span><?= esc($user_item['first_name']) ?> <?= esc($user_item['last_name']) ?></span>
                                    </div>
                                </td>
                                <td><?= esc($user_item['email']) ?></td>
                                <td>
                                    <?php
                                    $badgeClass = '';
                                    switch($user_item['user_type']) {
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
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= ucfirst(esc($user_item['user_type'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($user_item['facility_name'])): ?>
                                        <small><?= esc($user_item['facility_name']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted"><small>-</small></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($user_item['phone'] ?? '-') ?></td>
                                <td>
                                    <?php if ($user_item['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($user_item['created_at'])) ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('agency/users/view/' . $user_item['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('agency/users/edit/' . $user_item['id']) ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteUser(<?= $user_item['id'] ?>)" 
                                                class="btn btn-outline-danger" 
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        responsive: true,
        order: [[6, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search users..."
        }
    });
});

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
                            location.reload();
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

