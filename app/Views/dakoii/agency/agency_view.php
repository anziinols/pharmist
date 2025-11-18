<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .agency-logo-large {
        width: 200px;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .info-item {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-value {
        font-size: 1.1rem;
    }
</style>
<?= $this->endSection(); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-building text-primary me-2"></i>
                        <?= esc($agency['name']) ?>
                    </h5>
                    <div>
                        <a href="<?= base_url('dakoii/agencies/edit/' . $agency['id']) ?>" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i> Edit
                        </a>
                        <a href="<?= base_url('dakoii/agencies') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Agency Logo -->
                    <div class="col-md-3 text-center mb-4">
                        <?php if ($agency['logo']): ?>
                            <img src="<?= base_url($agency['logo']) ?>" 
                                 alt="Agency Logo" 
                                 class="agency-logo-large"
                                 onerror="this.src='<?= base_url('public/assets/images/no-image.png') ?>'">
                        <?php else: ?>
                            <div class="agency-logo-large bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 200px; height: 200px;">
                                <i class="bi bi-building" style="font-size: 4rem; color: #ccc;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="mt-3">
                            <?php if ($agency['status'] == 'active'): ?>
                                <span class="badge bg-success fs-6">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary fs-6">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Agency Information -->
                    <div class="col-md-9">
                        <div class="info-item">
                            <div class="info-label">Agency Code</div>
                            <div class="info-value"><strong><?= esc($agency['agency_code']) ?></strong></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Agency Name</div>
                            <div class="info-value"><?= esc($agency['name']) ?></div>
                        </div>

                        <?php if ($agency['description']): ?>
                        <div class="info-item">
                            <div class="info-label">Description</div>
                            <div class="info-value"><?= nl2br(esc($agency['description'])) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if ($agency['contact_person']): ?>
                        <div class="info-item">
                            <div class="info-label">Contact Person</div>
                            <div class="info-value">
                                <i class="bi bi-person-circle me-2"></i><?= esc($agency['contact_person']) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($agency['contact_email']): ?>
                        <div class="info-item">
                            <div class="info-label">Contact Email</div>
                            <div class="info-value">
                                <i class="bi bi-envelope me-2"></i>
                                <a href="mailto:<?= esc($agency['contact_email']) ?>"><?= esc($agency['contact_email']) ?></a>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($agency['contact_phone']): ?>
                        <div class="info-item">
                            <div class="info-label">Contact Phone</div>
                            <div class="info-value">
                                <i class="bi bi-phone me-2"></i><?= esc($agency['contact_phone']) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($agency['address']): ?>
                        <div class="info-item">
                            <div class="info-label">Address</div>
                            <div class="info-value">
                                <i class="bi bi-geo-alt me-2"></i><?= nl2br(esc($agency['address'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="info-item">
                            <div class="info-label">Created At</div>
                            <div class="info-value">
                                <i class="bi bi-calendar-plus me-2"></i><?= date('F d, Y h:i A', strtotime($agency['created_at'])) ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Last Updated</div>
                            <div class="info-value">
                                <i class="bi bi-calendar-check me-2"></i><?= date('F d, Y h:i A', strtotime($agency['updated_at'])) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>
