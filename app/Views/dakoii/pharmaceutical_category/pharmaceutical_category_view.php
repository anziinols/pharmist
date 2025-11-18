<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="row">
    <!-- Category Details Card -->
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-eye text-primary me-2"></i>
                        Category Details
                    </h5>
                    <div class="btn-group">
                        <a href="<?= base_url('dakoii/pharmaceutical-categories/edit/' . $category['id']) ?>" 
                           class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i> Edit
                        </a>
                        <a href="<?= base_url('dakoii/pharmaceutical-categories') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Category Code</p>
                        <h5><span class="badge bg-secondary"><?= esc($category['category_code']) ?></span></h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Status</p>
                        <?php if ($category['status'] == 'active'): ?>
                            <h5><span class="badge bg-success">Active</span></h5>
                        <?php else: ?>
                            <h5><span class="badge bg-secondary">Inactive</span></h5>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Category Name</p>
                        <h5><?= esc($category['name']) ?></h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <p class="info-label">Description</p>
                        <p><?= esc($category['description'] ?: 'No description provided') ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Created At</p>
                        <p><?= date('F d, Y h:i A', strtotime($category['created_at'])) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="info-label">Last Updated</p>
                        <p><?= date('F d, Y h:i A', strtotime($category['updated_at'])) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pharmaceuticals in this Category -->
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-capsule text-primary me-2"></i>
                        Pharmaceuticals in this Category
                        <span class="badge bg-info ms-2"><?= $pharmaceutical_count ?></span>
                    </h5>
                    <a href="<?= base_url('dakoii/pharmaceuticals/create') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-2"></i> Add Pharmaceutical
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($pharmaceuticals)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Code</th>
                                    <th>Name</th>
                                    <th>Generic Name</th>
                                    <th>Manufacturer</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pharmaceuticals as $index => $pharmaceutical): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><strong><?= esc($pharmaceutical['product_code']) ?></strong></td>
                                        <td><?= esc($pharmaceutical['name']) ?></td>
                                        <td><?= esc($pharmaceutical['generic_name'] ?: '-') ?></td>
                                        <td><?= esc($pharmaceutical['manufacturer'] ?: '-') ?></td>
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
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No pharmaceuticals in this category yet.</p>
                        <a href="<?= base_url('dakoii/pharmaceuticals/create') ?>" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i> Add First Pharmaceutical
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

