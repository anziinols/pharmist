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
                    <i class="bi bi-building" style="font-size: 2.5rem; color: var(--dakoii-accent);"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Agencies</h6>
                    <div class="stat-value"><?= $total_agencies ?></div>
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
                    <h6 class="text-muted mb-1">Active Agencies</h6>
                    <div class="stat-value"><?= $active_agencies ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Agencies Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-building text-primary me-2"></i>
            All Agencies
        </h5>
        <a href="<?= base_url('dakoii/agencies/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Create Agency
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="agenciesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Logo</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Contact Person</th>
                        <th>Contact Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($agencies)): ?>
                        <?php foreach ($agencies as $index => $agency): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?php if ($agency['logo']): ?>
                                        <img src="<?= base_url($agency['logo']) ?>" 
                                             alt="Logo" 
                                             class="agency-logo"
                                             onerror="this.src='<?= base_url('public/assets/images/no-image.png') ?>'">
                                    <?php else: ?>
                                        <div class="agency-logo bg-light d-flex align-items-center justify-content-center">
                                            <i class="bi bi-building text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= esc($agency['agency_code']) ?></strong></td>
                                <td><?= esc($agency['name']) ?></td>
                                <td><?= esc($agency['contact_person']) ?></td>
                                <td><?= esc($agency['contact_email']) ?></td>
                                <td>
                                    <?php if ($agency['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dakoii/agencies/view/' . $agency['id']) ?>" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dakoii/agencies/edit/' . $agency['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deleteAgency(<?= $agency['id'] ?>)" 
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
        $('#agenciesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            language: {
                search: "Search agencies:",
                lengthMenu: "Show _MENU_ agencies per page",
                info: "Showing _START_ to _END_ of _TOTAL_ agencies",
                infoEmpty: "No agencies available",
                zeroRecords: "No matching agencies found"
            }
        });
    });

    // Delete agency function
    function deleteAgency(id) {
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
                fetch('<?= base_url('dakoii/agencies/delete/') ?>' + id, {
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
                        text: 'An error occurred while deleting the agency'
                    });
                });
            }
        });
    }
</script>
<?php $this->endSection(); ?>
