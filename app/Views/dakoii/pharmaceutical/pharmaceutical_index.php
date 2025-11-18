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
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-capsule" style="font-size: 2.5rem; color: var(--dakoii-accent);"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Products</h6>
                    <div class="stat-value"><?= $total_pharmaceuticals ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Active Products</h6>
                    <div class="stat-value"><?= $active_pharmaceuticals ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-x-circle" style="font-size: 2.5rem; color: #dc3545;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Discontinued</h6>
                    <div class="stat-value"><?= $discontinued_pharmaceuticals ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pharmaceuticals Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-capsule text-primary me-2"></i>
            All Pharmaceuticals
        </h5>
        <a href="<?= base_url('dakoii/pharmaceuticals/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Create Pharmaceutical
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="pharmaceuticalsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Catalog Number</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Dosage Form</th>
                        <th>Strength</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pharmaceuticals)): ?>
                        <?php foreach ($pharmaceuticals as $index => $pharmaceutical): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong class="badge bg-secondary"><?= esc($pharmaceutical['catalog_number']) ?></strong></td>
                                <td><?= esc($pharmaceutical['generic_name']) ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= esc($pharmaceutical['category_name'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td><?= esc($pharmaceutical['dosage_form'] ?: '-') ?></td>
                                <td><?= esc($pharmaceutical['strength'] ?: '-') ?></td>
                                <td><?= esc($pharmaceutical['unit_of_measure'] ?: '-') ?></td>
                                <td>
                                    <?php if ($pharmaceutical['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php elseif ($pharmaceutical['status'] == 'discontinued'): ?>
                                        <span class="badge bg-danger">Discontinued</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dakoii/pharmaceuticals/view/' . $pharmaceutical['id']) ?>" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dakoii/pharmaceuticals/edit/' . $pharmaceutical['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deletePharmaceutical(<?= $pharmaceutical['id'] ?>)" 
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
        $('#pharmaceuticalsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            language: {
                search: "Search pharmaceuticals:",
                lengthMenu: "Show _MENU_ pharmaceuticals per page",
                info: "Showing _START_ to _END_ of _TOTAL_ pharmaceuticals",
                infoEmpty: "No pharmaceuticals available",
                zeroRecords: "No matching pharmaceuticals found"
            }
        });
    });

    // Delete pharmaceutical function
    function deletePharmaceutical(id) {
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
                fetch('<?= base_url('dakoii/pharmaceuticals/delete/') ?>' + id, {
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
                        text: 'An error occurred while deleting the pharmaceutical'
                    });
                });
            }
        });
    }
</script>
<?php $this->endSection(); ?>

