<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .image-preview {
        display: none;
        max-width: 200px;
        margin-top: 10px;
        border-radius: 10px;
    }

    .current-logo {
        max-width: 200px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
</style>
<?= $this->endSection(); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square text-primary me-2"></i>
                        Agency Information
                    </h5>
                    <a href="<?= base_url('dakoii/agencies') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="agencyForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="agency_code" class="form-label">Agency Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="agency_code" name="agency_code" value="<?= esc($agency['agency_code']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Agency Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= esc($agency['name']) ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= esc($agency['description']) ?></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="contact_person" class="form-label">Contact Person</label>
                            <input type="text" class="form-control" id="contact_person" name="contact_person" value="<?= esc($agency['contact_person']) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="contact_email" class="form-label">Contact Email</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= esc($agency['contact_email']) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="contact_phone" class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?= esc($agency['contact_phone']) ?>">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" <?= $agency['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $agency['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?= esc($agency['address']) ?></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="logo" class="form-label">Agency Logo</label>
                            <?php if ($agency['logo']): ?>
                                <div class="mb-2">
                                    <label class="form-label">Current Logo:</label><br>
                                    <img src="<?= base_url($agency['logo']) ?>" 
                                         alt="Current Logo" 
                                         class="current-logo"
                                         onerror="this.style.display='none';">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*" onchange="previewImage(this)">
                            <small class="text-muted">Max file size: 2MB. Allowed formats: JPG, PNG, GIF. Leave empty to keep current logo.</small>
                            <div class="invalid-feedback"></div>
                            <img id="logoPreview" class="image-preview" src="#" alt="Logo Preview" style="display: none;">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i> Update Agency
                        </button>
                        <a href="<?= base_url('dakoii/agencies') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // Preview image before upload
    function previewImage(input) {
        const preview = document.getElementById('logoPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }

    // Form submission
    $('#agencyForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: '<?= base_url('dakoii/agencies/update/' . $agency['id']) ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Refresh CSRF token
                    refreshCSRFToken();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    if (response.errors) {
                        // Display validation errors
                        $.each(response.errors, function(field, error) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field).next('.invalid-feedback').text(error);
                        });
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Failed to update agency'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating the agency'
                });
            }
        });
    });
</script>
<?php $this->endSection(); ?>
