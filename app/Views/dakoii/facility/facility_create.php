<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .image-preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .image-preview-item {
        position: relative;
        width: 100px;
        height: 100px;
    }

    .image-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 5px;
        border: 2px solid #ddd;
    }

    .image-preview-item .remove-btn {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
</style>
<?= $this->endSection(); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle text-primary me-2"></i>
                        Facility Information
                    </h5>
                    <a href="<?= base_url('dakoii/facilities') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form id="facilityForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="agency_id" class="form-label">Agency <span class="text-danger">*</span></label>
                            <select class="form-select" id="agency_id" name="agency_id" required>
                                <option value="">Select Agency</option>
                                <?php foreach ($agencies as $agency): ?>
                                    <option value="<?= $agency['id'] ?>"><?= esc($agency['name']) ?> (<?= esc($agency['agency_code']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="facility_code" class="form-label">Facility Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="facility_code" name="facility_code" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label">Facility Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gps_coordinates" class="form-label">GPS Coordinates</label>
                            <input type="text" class="form-control" id="gps_coordinates" name="gps_coordinates" 
                                   placeholder="e.g., 9.0820,8.6753">
                            <small class="text-muted">Format: latitude,longitude</small>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="image_files" class="form-label">Facility Images</label>
                            <input type="file" class="form-control" id="image_files" name="image_files[]" 
                                   accept="image/*" multiple onchange="previewImages(this)">
                            <small class="text-muted">Max file size: 2MB per image. Allowed formats: JPG, PNG, GIF. You can select multiple images.</small>
                            <div class="invalid-feedback"></div>
                            <div id="imagePreviewContainer" class="image-preview-container"></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i> Create Facility
                        </button>
                        <a href="<?= base_url('dakoii/facilities') ?>" class="btn btn-secondary">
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
    let selectedFiles = [];

    // Preview images before upload
    function previewImages(input) {
        const container = document.getElementById('imagePreviewContainer');
        container.innerHTML = '';
        selectedFiles = Array.from(input.files);

        selectedFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'image-preview-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-btn" onclick="removeImage(${index})">
                        <i class="bi bi-x"></i>
                    </button>
                `;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    // Remove image from preview
    function removeImage(index) {
        selectedFiles.splice(index, 1);
        
        // Update file input
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        document.getElementById('image_files').files = dataTransfer.files;
        
        // Update preview
        previewImages(document.getElementById('image_files'));
    }

    // Form submission
    $('#facilityForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);

        $.ajax({
            url: '<?= base_url('dakoii/facilities/store') ?>',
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
                        text: response.message || 'Failed to create facility'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while creating the facility'
                });
            }
        });
    });
</script>
<?php $this->endSection(); ?>

