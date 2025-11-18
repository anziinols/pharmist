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
                            <i class="bi bi-plus-circle text-primary me-2"></i>
                            Create Permission
                        </h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('dakoii/permissions') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dakoii/permissions/store') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="permission_name" class="form-label required-field">Permission Name</label>
                                <input type="text" class="form-control" id="permission_name" name="permission_name" 
                                       value="<?= old('permission_name') ?>" required>
                                <small class="text-muted">e.g., "Manage Users", "View Reports"</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="permission_slug" class="form-label required-field">Permission Slug</label>
                                <input type="text" class="form-control" id="permission_slug" name="permission_slug" 
                                       value="<?= old('permission_slug') ?>" required>
                                <small class="text-muted">e.g., "manage_users", "view_reports"</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control" id="category" name="category" 
                                       value="<?= old('category') ?>" list="categoryList">
                                <datalist id="categoryList">
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= esc($cat['category']) ?>">
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </datalist>
                                <small class="text-muted">e.g., "User Management", "Reports", "Settings"</small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label required-field">Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="active" <?= old('status', 'active') == 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= old('status') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?= old('description') ?></textarea>
                                <small class="text-muted">Describe what this permission allows users to do</small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="text-end">
                        <a href="<?= base_url('dakoii/permissions') ?>" class="btn btn-secondary me-2">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Create Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
// Auto-generate slug from permission name
document.getElementById('permission_name').addEventListener('input', function(e) {
    const slugField = document.getElementById('permission_slug');
    if (slugField.value === '' || slugField.dataset.autoGenerated === 'true') {
        const slug = e.target.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '_')
            .replace(/-+/g, '_');
        slugField.value = slug;
        slugField.dataset.autoGenerated = 'true';
    }
});

document.getElementById('permission_slug').addEventListener('input', function() {
    this.dataset.autoGenerated = 'false';
});
</script>

<?php $this->endSection(); ?>

