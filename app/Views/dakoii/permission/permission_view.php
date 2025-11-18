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
                            View Permission
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('dakoii/permissions/edit/' . $permission['id']) ?>" class="btn btn-primary me-2">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                        <a href="<?= base_url('dakoii/permissions') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Permission Details</h6>
                        
                        <div class="mb-3">
                            <strong>Permission Name:</strong><br>
                            <span><?= esc($permission['permission_name']) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Permission Slug:</strong><br>
                            <code><?= esc($permission['permission_slug']) ?></code>
                        </div>

                        <div class="mb-3">
                            <strong>Category:</strong><br>
                            <?php if (!empty($permission['category'])): ?>
                                <span class="badge bg-secondary"><?= esc($permission['category']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">No category</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <strong>Status:</strong><br>
                            <?php if ($permission['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Additional Information</h6>
                        
                        <div class="mb-3">
                            <strong>Description:</strong><br>
                            <?php if (!empty($permission['description'])): ?>
                                <span><?= esc($permission['description']) ?></span>
                            <?php else: ?>
                                <span class="text-muted">No description provided</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <strong>Created At:</strong><br>
                            <span><?= date('M d, Y h:i A', strtotime($permission['created_at'])) ?></span>
                        </div>

                        <div class="mb-3">
                            <strong>Updated At:</strong><br>
                            <span><?= date('M d, Y h:i A', strtotime($permission['updated_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="text-muted mb-3">
                    <i class="bi bi-people me-2"></i>Users with this Permission
                </h6>

                <?php if (!empty($users_with_permission)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>User Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users_with_permission as $user): ?>
                                    <tr>
                                        <td><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td><span class="badge bg-primary"><?= ucfirst(esc($user['user_type'])) ?></span></td>
                                        <td>
                                            <?php if ($user['status'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No users are currently assigned this permission.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

