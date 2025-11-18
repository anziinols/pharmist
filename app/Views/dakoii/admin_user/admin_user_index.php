<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill text-primary me-2"></i>
                    Agency Admin Users
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('dakoii/admin-users/create') ?>" class="btn btn-primary">
                    <i class="bi bi-person-plus me-2"></i>Add Admin User
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($admin_users)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0">No admin users found. Click the button above to add one.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="adminUsersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Agency</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admin_users as $admin): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar-small me-2">
                                            <?= strtoupper(substr($admin['first_name'], 0, 1)) ?>
                                        </div>
                                        <span><?= esc($admin['first_name']) ?> <?= esc($admin['last_name']) ?></span>
                                    </div>
                                </td>
                                <td><?= esc($admin['email']) ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= esc($admin['agency_name'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td><?= esc($admin['phone'] ?? '-') ?></td>
                                <td>
                                    <?php if ($admin['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($admin['created_at'])) ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('dakoii/admin-users/view/' . $admin['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('dakoii/admin-users/edit/' . $admin['id']) ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteAdminUser(<?= $admin['id'] ?>)" 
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
    $('#adminUsersTable').DataTable({
        responsive: true,
        order: [[5, 'desc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search admin users..."
        }
    });
});

function deleteAdminUser(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! This will delete the admin user and remove all their permissions.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('dakoii/admin-users/delete/') ?>' + id,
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
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete admin user', 'error');
                }
            });
        }
    });
}
</script>
<?php $this->endSection(); ?>

