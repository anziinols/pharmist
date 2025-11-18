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

    .facility-image-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
    }
</style>
<?= $this->endSection(); ?>

<!-- Statistics Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <i class="bi bi-hospital" style="font-size: 2.5rem; color: var(--dakoii-accent);"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Facilities</h6>
                    <div class="stat-value"><?= $total_facilities ?></div>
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
                    <h6 class="text-muted mb-1">Active Facilities</h6>
                    <div class="stat-value"><?= $active_facilities ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Facilities Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-hospital text-primary me-2"></i>
            All Facilities
        </h5>
        <a href="<?= base_url('dakoii/facilities/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Create Facility
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="facilitiesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Agency</th>
                        <th>GPS Coordinates</th>
                        <th>Images</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($facilities)): ?>
                        <?php foreach ($facilities as $index => $facility): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= esc($facility['facility_code']) ?></strong></td>
                                <td><?= esc($facility['name']) ?></td>
                                <td>
                                    <?php if (isset($facility['agency_name'])): ?>
                                        <span class="badge bg-info"><?= esc($facility['agency_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($facility['gps_coordinates'] ?? 'N/A') ?></td>
                                <td>
                                    <?php 
                                    if (!empty($facility['image_files'])) {
                                        $images = json_decode($facility['image_files'], true);
                                        if (is_array($images) && count($images) > 0):
                                    ?>
                                        <img src="<?= base_url($images[0]) ?>" 
                                             alt="Facility Image" 
                                             class="facility-image-thumb"
                                             onerror="this.src='<?= base_url('public/assets/images/no-image.png') ?>'">
                                        <?php if (count($images) > 1): ?>
                                            <span class="badge bg-secondary">+<?= count($images) - 1 ?></span>
                                        <?php endif; ?>
                                    <?php 
                                        else:
                                            echo '<span class="text-muted">No images</span>';
                                        endif;
                                    } else {
                                        echo '<span class="text-muted">No images</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($facility['status'] == 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('dakoii/facilities/view/' . $facility['id']) ?>" 
                                       class="btn btn-sm btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dakoii/facilities/edit/' . $facility['id']) ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="deleteFacility(<?= $facility['id'] ?>)" 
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
        $('#facilitiesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            language: {
                search: "Search facilities:",
                lengthMenu: "Show _MENU_ facilities per page",
                info: "Showing _START_ to _END_ of _TOTAL_ facilities",
                infoEmpty: "No facilities available",
                zeroRecords: "No matching facilities found"
            }
        });
    });

    // Delete facility function
    function deleteFacility(id) {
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
                fetch('<?= base_url('dakoii/facilities/delete/') ?>' + id, {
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
                        text: 'An error occurred while deleting the facility'
                    });
                });
            }
        });
    }
</script>
<?php $this->endSection(); ?>

