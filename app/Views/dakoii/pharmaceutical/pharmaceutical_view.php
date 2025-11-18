<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="row">
    <!-- Pharmaceutical Details Card -->
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-eye text-primary me-2"></i>
                        Pharmaceutical Details
                    </h5>
                    <div class="btn-group">
                        <a href="<?= base_url('dakoii/pharmaceuticals/edit/' . $pharmaceutical['id']) ?>" 
                           class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i> Edit
                        </a>
                        <a href="<?= base_url('dakoii/pharmaceuticals') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Basic Information -->
                <h6 class="text-primary border-bottom pb-2 mb-3">
                    <i class="bi bi-info-circle me-2"></i>Basic Information
                </h6>
                
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Catalog Number</p>
                        <h5><span class="badge bg-secondary"><?= esc($pharmaceutical['catalog_number']) ?></span></h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Status</p>
                        <?php if ($pharmaceutical['status'] == 'active'): ?>
                            <h5><span class="badge bg-success">Active</span></h5>
                        <?php elseif ($pharmaceutical['status'] == 'discontinued'): ?>
                            <h5><span class="badge bg-danger">Discontinued</span></h5>
                        <?php else: ?>
                            <h5><span class="badge bg-secondary">Inactive</span></h5>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Generic Name</p>
                        <h5><?= esc($pharmaceutical['generic_name']) ?></h5>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Category</p>
                        <h5>
                            <span class="badge bg-info">
                                <?= esc($pharmaceutical['category_name'] ?? 'N/A') ?>
                            </span>
                        </h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Category Code</p>
                        <h5><span class="badge bg-secondary"><?= esc($pharmaceutical['category_code'] ?? 'N/A') ?></span></h5>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Item Description</p>
                        <p><?= esc($pharmaceutical['item_description'] ?: 'No description provided') ?></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Remarks</p>
                        <p><?= esc($pharmaceutical['remarks'] ?: 'No remarks') ?></p>
                    </div>
                </div>

                <!-- Product Details -->
                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                    <i class="bi bi-box-seam me-2"></i>Product Details
                </h6>

                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <p class="info-label">Dosage Form</p>
                        <p><?= esc($pharmaceutical['dosage_form'] ?: '-') ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p class="info-label">Strength</p>
                        <p><?= esc($pharmaceutical['strength'] ?: '-') ?></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p class="info-label">Unit of Measure</p>
                        <p><?= esc($pharmaceutical['unit_of_measure'] ?: '-') ?></p>
                    </div>
                </div>

                <!-- Inventory & Storage -->
                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                    <i class="bi bi-box me-2"></i>Inventory & Storage
                </h6>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Reorder Level</p>
                        <p>
                            <?= $pharmaceutical['reorder_level'] ? number_format($pharmaceutical['reorder_level']) : '0' ?> 
                            <?= $pharmaceutical['unit_of_measure'] ?: 'units' ?>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Expiry Alert Days</p>
                        <p><?= $pharmaceutical['expiry_alert_days'] ? $pharmaceutical['expiry_alert_days'] . ' days' : '30 days' ?></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Storage Conditions</p>
                        <p><?= esc($pharmaceutical['storage_conditions'] ?: 'No storage conditions specified') ?></p>
                    </div>
                </div>

                <!-- Timestamps -->
                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">
                    <i class="bi bi-clock-history me-2"></i>Record Information
                </h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Created At</p>
                        <p><?= date('F d, Y h:i A', strtotime($pharmaceutical['created_at'])) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Last Updated</p>
                        <p><?= date('F d, Y h:i A', strtotime($pharmaceutical['updated_at'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

