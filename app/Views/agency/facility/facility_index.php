<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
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
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-hospital" style="font-size: 2.5rem; color: var(--pharma-primary);"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Facilities</h6>
                        <h2 class="mb-0" style="color: var(--pharma-primary);"><?= $total_facilities ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Active Facilities</h6>
                        <h2 class="mb-0" style="color: #28a745;"><?= $active_facilities ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Facilities Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="bi bi-hospital text-primary me-2"></i>
                    Facilities Management
                </h5>
            </div>
            <?php if ($user['user_type'] === 'admin'): ?>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('agency/facilities/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add New Facility
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($facilities)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0">No facilities found. <?= $user['user_type'] === 'admin' ? 'Click the button above to add one.' : '' ?></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="facilitiesTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>GPS Coordinates</th>
                            <th>Images</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($facilities as $index => $facility): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= esc($facility['facility_code']) ?></strong></td>
                                <td><?= esc($facility['name']) ?></td>
                                <td><?= esc($facility['gps_coordinates'] ?? '-') ?></td>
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
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('agency/facilities/view/' . $facility['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($user['user_type'] === 'admin'): ?>
                                        <a href="<?= base_url('agency/facilities/edit/' . $facility['id']) ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button onclick="deleteFacility(<?= $facility['id'] ?>)" 
                                                class="btn btn-outline-danger" 
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <?php endif; ?>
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
                fetch('<?= base_url('agency/facilities/delete/') ?>' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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

