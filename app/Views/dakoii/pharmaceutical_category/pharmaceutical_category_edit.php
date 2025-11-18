<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-pencil text-primary me-2"></i>
                Edit Pharmaceutical Category
            </h5>
            <a href="<?= base_url('dakoii/pharmaceutical-categories') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to List
            </a>
        </div>
    </div>
    <div class="card-body">
        <form id="editCategoryForm" method="post">
            <?= csrf_field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category_code" class="form-label required-field">Category Code</label>
                    <input type="text" class="form-control" id="category_code" name="category_code" 
                           value="<?= esc($category['category_code']) ?>" required
                           style="text-transform: uppercase;">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Unique code to identify the category</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label required-field">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?= esc($category['name']) ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" 
                          rows="4"><?= esc($category['description']) ?></textarea>
                <div class="invalid-feedback"></div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label required-field">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="active" <?= $category['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $category['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
                <div class="invalid-feedback"></div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('dakoii/pharmaceutical-categories') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i> Update Category
                </button>
            </div>
        </form>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    $(document).ready(function() {
        // Auto-uppercase category code
        $('#category_code').on('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Form submission
        $('#editCategoryForm').on('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            
            const formData = new FormData(this);
            
            $.ajax({
                url: '<?= base_url('dakoii/pharmaceutical-categories/update/' . $category['id']) ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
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
                            $.each(response.errors, function(field, message) {
                                $('#' + field).addClass('is-invalid');
                                $('#' + field).next('.invalid-feedback').text(message);
                            });
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message
                        });
                    }
                    refreshCSRFToken();
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while updating the category'
                    });
                    refreshCSRFToken();
                }
            });
        });
    });
</script>
<?php $this->endSection(); ?>

