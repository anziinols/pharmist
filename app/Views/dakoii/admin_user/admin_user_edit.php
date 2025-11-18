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
                            <i class="bi bi-pencil text-primary me-2"></i>
                            Edit Agency Admin User
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('dakoii/admin-users') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dakoii/admin-users/update/' . $admin_user['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="agency_id" class="form-label required-field">Agency</label>
                                <select name="agency_id" id="agency_id" class="form-select" required>
                                    <option value="">Select Agency</option>
                                    <?php foreach ($agencies as $agency): ?>
                                        <option value="<?= $agency['id'] ?>" 
                                                <?= old('agency_id', $admin_user['agency_id']) == $agency['id'] ? 'selected' : '' ?>>
                                            <?= esc($agency['name']) ?> (<?= esc($agency['agency_code']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label required-field">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= old('email', $admin_user['email']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="first_name" class="form-label required-field">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?= old('first_name', $admin_user['first_name']) ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="last_name" class="form-label required-field">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="<?= old('last_name', $admin_user['last_name']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="text-muted">Leave blank to keep current password. Minimum 4 characters if changing.</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="<?= old('phone', $admin_user['phone']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label required-field">Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="active" <?= old('status', $admin_user['status']) == 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= old('status', $admin_user['status']) == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-3">
                        <i class="bi bi-shield-lock me-2"></i>Assign Permissions
                    </h6>

                    <?php if (!empty($permissions)): ?>
                        <div class="row">
                            <?php foreach ($permissions as $category => $perms): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <strong><?= esc($category) ?></strong>
                                        </div>
                                        <div class="card-body">
                                            <?php foreach ($perms as $permission): ?>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="permissions[]" 
                                                           value="<?= $permission['id'] ?>" 
                                                           id="perm_<?= $permission['id'] ?>"
                                                           <?= in_array($permission['id'], $user_permission_ids) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="perm_<?= $permission['id'] ?>">
                                                        <?= esc($permission['permission_name']) ?>
                                                        <?php if (!empty($permission['description'])): ?>
                                                            <br><small class="text-muted"><?= esc($permission['description']) ?></small>
                                                        <?php endif; ?>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No permissions available. Please create permissions first.</p>
                    <?php endif; ?>

                    <hr class="my-4">

                    <div class="text-end">
                        <a href="<?= base_url('dakoii/admin-users') ?>" class="btn btn-secondary me-2">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Admin User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

