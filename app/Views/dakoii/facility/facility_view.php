<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .info-label {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-size: 1.1rem;
        color: #212529;
    }

    .facility-images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 1rem;
    }

    .facility-image-item {
        position: relative;
        padding-top: 75%; /* 4:3 Aspect Ratio */
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .facility-image-item img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .facility-image-item img:hover {
        transform: scale(1.05);
    }

    .badge-large {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
</style>
<?= $this->endSection(); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-eye text-primary me-2"></i>
                        Facility Details
                    </h5>
                    <div>
                        <a href="<?= base_url('dakoii/facilities/edit/' . $facility['id']) ?>" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i> Edit
                        </a>
                        <a href="<?= base_url('dakoii/facilities') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <div class="info-card">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </h6>
                            
                            <div class="mb-3">
                                <div class="info-label">Facility Code</div>
                                <div class="info-value">
                                    <strong><?= esc($facility['facility_code']) ?></strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Facility Name</div>
                                <div class="info-value"><?= esc($facility['name']) ?></div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Agency</div>
                                <div class="info-value">
                                    <?php if (isset($facility['agency_name'])): ?>
                                        <span class="badge bg-info badge-large">
                                            <?= esc($facility['agency_name']) ?>
                                            <?php if (isset($facility['agency_code'])): ?>
                                                (<?= esc($facility['agency_code']) ?>)
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    <?php if ($facility['status'] == 'active'): ?>
                                        <span class="badge bg-success badge-large">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary badge-large">Inactive</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="col-md-6">
                        <div class="info-card">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-geo-alt me-2"></i>Location & Dates
                            </h6>
                            
                            <div class="mb-3">
                                <div class="info-label">GPS Coordinates</div>
                                <div class="info-value">
                                    <?php if (!empty($facility['gps_coordinates'])): ?>
                                        <i class="bi bi-pin-map text-danger"></i> 
                                        <?= esc($facility['gps_coordinates']) ?>
                                        <br>
                                        <a href="https://www.google.com/maps?q=<?= esc($facility['gps_coordinates']) ?>" 
                                           target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="bi bi-map me-1"></i> View on Map
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Not specified</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Created At</div>
                                <div class="info-value">
                                    <i class="bi bi-calendar-check"></i>
                                    <?= date('M d, Y H:i', strtotime($facility['created_at'])) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="info-label">Last Updated</div>
                                <div class="info-value">
                                    <i class="bi bi-calendar-event"></i>
                                    <?= date('M d, Y H:i', strtotime($facility['updated_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <div class="info-card">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-file-text me-2"></i>Description
                            </h6>
                            <div class="info-value">
                                <?php if (!empty($facility['description'])): ?>
                                    <?= nl2br(esc($facility['description'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">No description provided</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="col-md-12">
                        <div class="info-card">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-images me-2"></i>Facility Images
                            </h6>
                            <?php 
                            if (!empty($facility['image_files'])) {
                                $images = json_decode($facility['image_files'], true);
                                if (is_array($images) && count($images) > 0):
                            ?>
                                <div class="facility-images-grid">
                                    <?php foreach ($images as $image): ?>
                                        <div class="facility-image-item">
                                            <img src="<?= base_url($image) ?>" 
                                                 alt="Facility Image" 
                                                 onclick="viewImage('<?= base_url($image) ?>')"
                                                 onerror="this.src='<?= base_url('public/assets/images/no-image.png') ?>'">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php 
                                else:
                                    echo '<p class="text-muted">No images available</p>';
                                endif;
                            } else {
                                echo '<p class="text-muted">No images available</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // View image in modal
    function viewImage(imageUrl) {
        Swal.fire({
            imageUrl: imageUrl,
            imageAlt: 'Facility Image',
            showConfirmButton: false,
            showCloseButton: true,
            width: '80%',
            padding: '1rem',
            background: '#fff',
            customClass: {
                image: 'img-fluid'
            }
        });
    }
</script>
<?php $this->endSection(); ?>

