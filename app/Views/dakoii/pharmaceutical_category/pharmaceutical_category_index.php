<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dakoii-primary);
    }
</style>
<?= $this->endSection(); ?>

<!-- Statistics Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-tags" style="font-size: 2.5rem; color: var(--dakoii-accent);"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Categories</h6>
                    <div class="stat-value"><?= $total_categories ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Active Categories</h6>
                    <div class="stat-value"><?= $active_categories ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-tags text-primary me-2"></i>
            All Pharmaceutical Categories
        </h5>
        <a href="<?= base_url('dakoii/pharmaceutical-categories/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Create Category
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="categoriesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Pharmaceuticals</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $index => $category): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong class="badge bg-secondary"><?= esc($category['category_code']) ?></strong></td>
                                <td><?= esc($category['name']) ?></td>
                                <td><?= esc(substr($category['description'] ?? '', 0, 50)) ?><?= strlen($category['description'] ?? '') > 50 ? '...' : '' ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= $category['pharmaceutical_count'] ?? 0 ?> Products
                                    </span>
                                </td>
                                <td>
                                    <?php if ($category['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dakoii/pharmaceutical-categories/view/' . $category['id']) ?>" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dakoii/pharmaceutical-categories/edit/' . $category['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deleteCategory(<?= $category['id'] ?>)" 
                                            class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#categoriesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            language: {
                search: "Search categories:",
                lengthMenu: "Show _MENU_ categories per page",
                info: "Showing _START_ to _END_ of _TOTAL_ categories",
                infoEmpty: "No categories available",
                zeroRecords: "No matching categories found"
            }
        });
    });

    // Delete category function
    function deleteCategory(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= base_url('dakoii/pharmaceutical-categories/delete/') ?>' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while deleting the category'
                    });
                });
            }
        });
    }
</script>
<?php $this->endSection(); ?>

