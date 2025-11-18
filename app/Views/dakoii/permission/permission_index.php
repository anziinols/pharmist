<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock-fill text-primary me-2"></i>
                    System Permissions
                </h5>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('dakoii/permissions/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add Permission
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($permissions)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0">No permissions found. Click the button above to add one.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="permissionsTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>Permission Name</th>
                            <th>Slug</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $permission): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($permission['permission_name']) ?></strong>
                                </td>
                                <td>
                                    <code><?= esc($permission['permission_slug']) ?></code>
                                </td>
                                <td>
                                    <?php if (!empty($permission['category'])): ?>
                                        <span class="badge bg-secondary"><?= esc($permission['category']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($permission['description'])): ?>
                                        <?= esc(substr($permission['description'], 0, 50)) . (strlen($permission['description']) > 50 ? '...' : '') ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($permission['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($permission['created_at'])) ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('dakoii/permissions/view/' . $permission['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('dakoii/permissions/edit/' . $permission['id']) ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deletePermission(<?= $permission['id'] ?>)" 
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
    $('#permissionsTable').DataTable({
        responsive: true,
        order: [[2, 'asc'], [0, 'asc']],
        pageLength: 25,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search permissions..."
        }
    });
});

function deletePermission(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this! Make sure no users are assigned this permission.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e94560',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('dakoii/permissions/delete/') ?>' + id,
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
                    Swal.fire('Error!', 'Failed to delete permission', 'error');
                }
            });
        }
    });
}
</script>

<?php $this->endSection(); ?>

