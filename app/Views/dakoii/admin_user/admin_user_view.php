<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">
                            <i class="bi bi-eye text-primary me-2"></i>
                            View Agency Admin User
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('dakoii/admin-users/edit/' . $admin_user['id']) ?>" class="btn btn-primary me-2">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <a href="<?= base_url('dakoii/admin-users') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Personal Information</h6>
                        
                        <div class="mb-3">
                            <strong>Full Name:</strong><br>
                            <span><?= esc($admin_user['first_name']) ?> <?= esc($admin_user['last_name']) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Email:</strong><br>
                            <span><?= esc($admin_user['email']) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Phone:</strong><br>
                            <span><?= esc($admin_user['phone'] ?? '-') ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>User Type:</strong><br>
                            <span class="badge bg-primary"><?= ucfirst(esc($admin_user['user_type'])) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Status:</strong><br>
                            <?php if ($admin_user['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Agency Information</h6>
                        
                        <div class="mb-3">
                            <strong>Agency Name:</strong><br>
                            <span><?= esc($admin_user['agency_name'] ?? 'N/A') ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Agency Code:</strong><br>
                            <span class="badge bg-info"><?= esc($admin_user['agency_code'] ?? 'N/A') ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Last Login:</strong><br>
                            <span><?= $admin_user['last_login'] ? date('M d, Y h:i A', strtotime($admin_user['last_login'])) : 'Never' ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Created At:</strong><br>
                            <span><?= date('M d, Y h:i A', strtotime($admin_user['created_at'])) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Updated At:</strong><br>
                            <span><?= date('M d, Y h:i A', strtotime($admin_user['updated_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="text-muted mb-3">
                    <i class="bi bi-shield-lock me-2"></i>Assigned Permissions
                </h6>

                <?php if (!empty($user_permissions)): ?>
                    <div class="row">
                        <?php 
                        // Group permissions by category
                        $grouped = [];
                        foreach ($user_permissions as $perm) {
                            $cat = $perm['category'] ?: 'Uncategorized';
                            if (!isset($grouped[$cat])) {
                                $grouped[$cat] = [];
                            }
                            $grouped[$cat][] = $perm;
                        }
                        ?>
                        
                        <?php foreach ($grouped as $category => $perms): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <strong><?= esc($category) ?></strong>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <?php foreach ($perms as $perm): ?>
                                                <li class="mb-2">
                                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                                    <?= esc($perm['permission_name']) ?>
                                                    <?php if (!empty($perm['description'])): ?>
                                                        <br><small class="text-muted ms-4"><?= esc($perm['description']) ?></small>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No permissions assigned to this user yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

