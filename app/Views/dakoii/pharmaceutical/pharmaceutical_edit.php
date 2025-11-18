<?php
$this->extend('dakoii/dakoii_template');
$this->section('content');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-pencil text-primary me-2"></i>
                Edit Pharmaceutical Product
            </h5>
            <a href="<?= base_url('dakoii/pharmaceuticals') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to List
            </a>
        </div>
    </div>
    <div class="card-body">
        <form id="editPharmaceuticalForm" method="post">
            <?= csrf_field() ?>
            
            <div class="row">
                <!-- Basic Information -->
                <div class="col-12 mb-3">
                    <h6 class="text-primary border-bottom pb-2">
                        <i class="bi bi-info-circle me-2"></i>Basic Information
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label required-field">Category</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $pharmaceutical['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?> (<?= esc($category['category_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="catalog_number" class="form-label required-field">Catalog Number</label>
                    <input type="text" class="form-control" id="catalog_number" name="catalog_number" 
                           value="<?= esc($pharmaceutical['catalog_number']) ?>" required
                           style="text-transform: uppercase;">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Unique catalog number to identify the product</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="generic_name" class="form-label required-field">Generic Name</label>
                    <input type="text" class="form-control" id="generic_name" name="generic_name" 
                           value="<?= esc($pharmaceutical['generic_name']) ?>" required>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="item_description" class="form-label">Item Description</label>
                    <textarea class="form-control" id="item_description" name="item_description" 
                              rows="3"><?= esc($pharmaceutical['item_description']) ?></textarea>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea class="form-control" id="remarks" name="remarks" 
                              rows="2"><?= esc($pharmaceutical['remarks']) ?></textarea>
                    <div class="invalid-feedback"></div>
                </div>

                <!-- Product Details -->
                <div class="col-12 mb-3 mt-3">
                    <h6 class="text-primary border-bottom pb-2">
                        <i class="bi bi-box-seam me-2"></i>Product Details
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="dosage_form" class="form-label">Dosage Form</label>
                    <input type="text" class="form-control" id="dosage_form" name="dosage_form" 
                           value="<?= esc($pharmaceutical['dosage_form']) ?>"
                           placeholder="e.g., Tablet, Capsule, Syrup, Injection, Cream">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Enter the dosage form for this pharmaceutical</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="strength" class="form-label">Strength</label>
                    <input type="text" class="form-control" id="strength" name="strength" 
                           value="<?= esc($pharmaceutical['strength']) ?>">
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="unit_of_measure" class="form-label">Unit of Measure</label>
                    <input type="text" class="form-control" id="unit_of_measure" name="unit_of_measure" 
                           value="<?= esc($pharmaceutical['unit_of_measure']) ?>"
                           placeholder="e.g., Box, Bottle, Piece, Pack, Vial, Tube">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Enter the unit of measure for this pharmaceutical</small>
                </div>

                <!-- Inventory & Storage -->
                <div class="col-12 mb-3 mt-3">
                    <h6 class="text-primary border-bottom pb-2">
                        <i class="bi bi-box me-2"></i>Inventory & Storage
                    </h6>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="reorder_level" class="form-label">Reorder Level</label>
                    <input type="number" class="form-control" id="reorder_level" name="reorder_level" 
                           min="0" value="<?= esc($pharmaceutical['reorder_level']) ?>">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Minimum stock level before reorder alert</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="expiry_alert_days" class="form-label">Expiry Alert (Days)</label>
                    <input type="number" class="form-control" id="expiry_alert_days" name="expiry_alert_days" 
                           min="0" value="<?= esc($pharmaceutical['expiry_alert_days']) ?>">
                    <div class="invalid-feedback"></div>
                    <small class="text-muted">Days before expiry to show alert</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="storage_conditions" class="form-label">Storage Conditions</label>
                    <textarea class="form-control" id="storage_conditions" name="storage_conditions" 
                              rows="2"><?= esc($pharmaceutical['storage_conditions']) ?></textarea>
                    <div class="invalid-feedback"></div>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="status" class="form-label required-field">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" <?= $pharmaceutical['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $pharmaceutical['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="discontinued" <?= $pharmaceutical['status'] == 'discontinued' ? 'selected' : '' ?>>Discontinued</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= base_url('dakoii/pharmaceuticals') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i> Update Pharmaceutical
                </button>
            </div>
        </form>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    $(document).ready(function() {
        // Auto-uppercase catalog number
        $('#catalog_number').on('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Form submission
        $('#editPharmaceuticalForm').on('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            
            const formData = new FormData(this);
            
            $.ajax({
                url: '<?= base_url('dakoii/pharmaceuticals/update/' . $pharmaceutical['id']) ?>',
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
                        text: 'An error occurred while updating the pharmaceutical'
                    });
                    refreshCSRFToken();
                }
            });
        });
    });
</script>
<?php $this->endSection(); ?>

