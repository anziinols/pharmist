<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .order-items-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .order-item-row {
        background: white;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        border: 1px solid #dee2e6;
    }
    .item-number {
        font-weight: bold;
        color: var(--pharma-primary);
        margin-bottom: 10px;
    }
    .remove-item-btn {
        position: absolute;
        top: 10px;
        right: 10px;
    }
</style>
<?= $this->endSection(); ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0">
            <i class="bi bi-pencil text-primary me-2"></i>
            Edit Order
        </h5>
    </div>
    <div class="card-body">
        <form id="orderForm" method="post">
            <?= csrf_field() ?>
            
            <!-- Order Information -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="order_number" class="form-label required-field">Order Number</label>
                    <input type="text" class="form-control" id="order_number" name="order_number" 
                           value="<?= esc($order['order_number']) ?>" readonly required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="facility_id" class="form-label required-field">Facility</label>
                    <select class="form-select" id="facility_id" name="facility_id" required>
                        <option value="">Select Facility</option>
                        <?php foreach ($facilities as $facility): ?>
                            <option value="<?= $facility['id'] ?>" <?= $facility['id'] == $order['facility_id'] ? 'selected' : '' ?>>
                                <?= esc($facility['name']) ?> (<?= esc($facility['facility_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <!-- Supplier Information -->
            <h6 class="mt-4 mb-3"><i class="bi bi-building me-2"></i>Supplier Information</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="supplier_name" class="form-label required-field">Supplier Name</label>
                    <input type="text" class="form-control" id="supplier_name" name="supplier_name" 
                           value="<?= esc($order['supplier_name']) ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="supplier_contact" class="form-label">Contact Person</label>
                    <input type="text" class="form-control" id="supplier_contact" name="supplier_contact"
                           value="<?= esc($order['supplier_contact'] ?? '') ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="supplier_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="supplier_email" name="supplier_email"
                           value="<?= esc($order['supplier_email'] ?? '') ?>">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="supplier_phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="supplier_phone" name="supplier_phone"
                           value="<?= esc($order['supplier_phone'] ?? '') ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <!-- Order Dates -->
            <h6 class="mt-4 mb-3"><i class="bi bi-calendar me-2"></i>Order Dates</h6>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="order_date" class="form-label required-field">Order Date</label>
                    <input type="date" class="form-control" id="order_date" name="order_date" 
                           value="<?= esc($order['order_date']) ?>" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="expected_delivery_date" class="form-label">Expected Delivery Date</label>
                    <input type="date" class="form-control" id="expected_delivery_date" name="expected_delivery_date"
                           value="<?= esc($order['expected_delivery_date'] ?? '') ?>">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="actual_delivery_date" class="form-label">Actual Delivery Date</label>
                    <input type="date" class="form-control" id="actual_delivery_date" name="actual_delivery_date"
                           value="<?= esc($order['actual_delivery_date'] ?? '') ?>">
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <!-- Order Items -->
            <h6 class="mt-4 mb-3"><i class="bi bi-box-seam me-2"></i>Order Items</h6>
            <div class="order-items-section">
                <div id="orderItemsContainer"></div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                    <i class="bi bi-plus-circle me-1"></i>Add Item
                </button>
            </div>

            <!-- Order Summary -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"><?= esc($order['notes'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label required-field">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="draft" <?= $order['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        <option value="received" <?= $order['status'] === 'received' ? 'selected' : '' ?>>Received</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Total Amount</label>
                    <input type="text" class="form-control" id="total_amount_display" readonly value="$<?= number_format($order['total_amount'], 2) ?>">
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between mt-4">
                <a href="<?= base_url('agency/orders') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Orders
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="bi bi-save me-2"></i>Update Order
                </button>
            </div>
        </form>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    let itemCounter = 0;
    const existingItems = <?= json_encode($items) ?>;

    $(document).ready(function() {
        // Load existing items
        if (existingItems && existingItems.length > 0) {
            existingItems.forEach(item => {
                addOrderItem(item);
            });
        } else {
            // Add at least one empty item
            addOrderItem();
        }

        // Add item button
        $('#addItemBtn').on('click', function() {
            addOrderItem();
        });

        // Form submission
        $('#orderForm').on('submit', function(e) {
            e.preventDefault();
            
            // Validate that at least one item exists
            if ($('.order-item-row').length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Please add at least one item to the order'
                });
                return;
            }

            const submitBtn = $('#submitBtn');
            submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Updating...');

            // Collect all form data including items
            const formData = new FormData(this);

            fetch('<?= base_url('agency/orders/update/' . $order['id']) ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to update order'
                    });
                    
                    // Display validation errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            const input = $(`[name="${key}"]`);
                            input.addClass('is-invalid');
                            input.siblings('.invalid-feedback').text(data.errors[key]);
                        });
                    }
                    
                    submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Update Order');
                }
                // Refresh CSRF token
                refreshCSRFToken();
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating the order'
                });
                submitBtn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Update Order');
            });
        });
    });

    function addOrderItem(itemData = null) {
        itemCounter++;
        const item = itemData || {};
        
        const itemHtml = `
            <div class="order-item-row position-relative" data-item-index="${itemCounter}">
                <button type="button" class="btn btn-sm btn-danger remove-item-btn" onclick="removeOrderItem(${itemCounter})">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="item-number">Item #${itemCounter}</div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="items[${itemCounter}][product_name]" 
                               value="${item.product_name || ''}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product Code</label>
                        <input type="text" class="form-control" name="items[${itemCounter}][product_code]"
                               value="${item.product_code || ''}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="items[${itemCounter}][description]" rows="2">${item.description || ''}</textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="number" class="form-control item-quantity" name="items[${itemCounter}][quantity]" 
                               value="${item.quantity || ''}" min="1" step="1" required onchange="calculateItemTotal(${itemCounter})">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Unit</label>
                        <input type="text" class="form-control" name="items[${itemCounter}][unit]" 
                               value="${item.unit || ''}" placeholder="e.g., bottles, boxes">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Unit Price</label>
                        <input type="number" class="form-control item-unit-price" name="items[${itemCounter}][unit_price]" 
                               value="${item.unit_price || 0}" min="0" step="0.01" onchange="calculateItemTotal(${itemCounter})">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Total Price</label>
                        <input type="text" class="form-control item-total-price" id="item_total_${itemCounter}" 
                               readonly value="$${item.total_price ? parseFloat(item.total_price).toFixed(2) : '0.00'}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Batch Number</label>
                        <input type="text" class="form-control" name="items[${itemCounter}][batch_number]"
                               value="${item.batch_number || ''}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" class="form-control" name="items[${itemCounter}][expiry_date]"
                               value="${item.expiry_date || ''}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Item Notes</label>
                        <textarea class="form-control" name="items[${itemCounter}][notes]" rows="2">${item.notes || ''}</textarea>
                    </div>
                </div>
            </div>
        `;
        
        $('#orderItemsContainer').append(itemHtml);
        updateItemNumbers();
    }

    function removeOrderItem(index) {
        $(`.order-item-row[data-item-index="${index}"]`).remove();
        updateItemNumbers();
        calculateOrderTotal();
    }

    function updateItemNumbers() {
        $('.order-item-row').each(function(index) {
            $(this).find('.item-number').text(`Item #${index + 1}`);
        });
    }

    function calculateItemTotal(index) {
        const row = $(`.order-item-row[data-item-index="${index}"]`);
        const quantity = parseFloat(row.find('.item-quantity').val()) || 0;
        const unitPrice = parseFloat(row.find('.item-unit-price').val()) || 0;
        const total = quantity * unitPrice;
        
        row.find('.item-total-price').val('$' + total.toFixed(2));
        calculateOrderTotal();
    }

    function calculateOrderTotal() {
        let total = 0;
        $('.order-item-row').each(function() {
            const quantity = parseFloat($(this).find('.item-quantity').val()) || 0;
            const unitPrice = parseFloat($(this).find('.item-unit-price').val()) || 0;
            total += quantity * unitPrice;
        });
        
        $('#total_amount_display').val('$' + total.toFixed(2));
    }
</script>
<?php $this->endSection(); ?>

