<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .info-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .info-row {
        margin-bottom: 15px;
    }
    .info-label {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .info-value {
        color: #212529;
        font-size: 1.1rem;
    }
    .status-badge-large {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    .items-table th {
        background-color: var(--pharma-light);
        font-weight: 600;
    }
</style>
<?= $this->endSection(); ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-cart text-primary me-2"></i>
                Order Details
            </h5>
            <?php
            $statusColors = [
                'draft' => 'secondary',
                'pending' => 'warning',
                'confirmed' => 'info',
                'received' => 'success',
                'cancelled' => 'danger'
            ];
            $color = $statusColors[$order['status']] ?? 'secondary';
            ?>
            <span class="badge bg-<?= $color ?> status-badge-large"><?= ucfirst($order['status']) ?></span>
        </div>
    </div>
    <div class="card-body">
        
        <!-- Order Information -->
        <div class="info-card">
            <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Order Information</h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Order Number</div>
                        <div class="info-value"><strong><?= esc($order['order_number']) ?></strong></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Facility</div>
                        <div class="info-value"><?= esc($order['facility_name']) ?> (<?= esc($order['facility_code']) ?>)</div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Created By</div>
                        <div class="info-value"><?= esc($order['first_name']) ?> <?= esc($order['last_name']) ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Created On</div>
                        <div class="info-value"><?= date('F d, Y h:i A', strtotime($order['created_at'])) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Supplier Information -->
        <div class="info-card">
            <h6 class="mb-3"><i class="bi bi-building me-2"></i>Supplier Information</h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Supplier Name</div>
                        <div class="info-value"><?= esc($order['supplier_name']) ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Contact Person</div>
                        <div class="info-value"><?= esc($order['supplier_contact'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= esc($order['supplier_email'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Phone</div>
                        <div class="info-value"><?= esc($order['supplier_phone'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Dates -->
        <div class="info-card">
            <h6 class="mb-3"><i class="bi bi-calendar me-2"></i>Order Dates</h6>
            <div class="row">
                <div class="col-md-4">
                    <div class="info-row">
                        <div class="info-label">Order Date</div>
                        <div class="info-value"><?= date('F d, Y', strtotime($order['order_date'])) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-row">
                        <div class="info-label">Expected Delivery</div>
                        <div class="info-value"><?= $order['expected_delivery_date'] ? date('F d, Y', strtotime($order['expected_delivery_date'])) : '-' ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-row">
                        <div class="info-label">Actual Delivery</div>
                        <div class="info-value"><?= $order['actual_delivery_date'] ? date('F d, Y', strtotime($order['actual_delivery_date'])) : '-' ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="info-card">
            <h6 class="mb-3"><i class="bi bi-box-seam me-2"></i>Order Items</h6>
            <?php if (empty($items)): ?>
                <p class="text-muted">No items in this order.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table items-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $index => $item): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= esc($item['product_name']) ?></strong>
                                        <?php if ($item['description']): ?>
                                            <br><small class="text-muted"><?= esc($item['description']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($item['product_code'] ?? '-') ?></td>
                                    <td><?= esc($item['quantity']) ?></td>
                                    <td><?= esc($item['unit'] ?? '-') ?></td>
                                    <td>$<?= number_format($item['unit_price'], 2) ?></td>
                                    <td><strong>$<?= number_format($item['total_price'], 2) ?></strong></td>
                                </tr>
                                <?php if ($item['batch_number'] || $item['expiry_date'] || $item['notes']): ?>
                                    <tr>
                                        <td colspan="7" class="bg-light">
                                            <small>
                                                <?php if ($item['batch_number']): ?>
                                                    <strong>Batch:</strong> <?= esc($item['batch_number']) ?> &nbsp;
                                                <?php endif; ?>
                                                <?php if ($item['expiry_date']): ?>
                                                    <strong>Expiry:</strong> <?= date('M d, Y', strtotime($item['expiry_date'])) ?> &nbsp;
                                                <?php endif; ?>
                                                <?php if ($item['notes']): ?>
                                                    <strong>Notes:</strong> <?= esc($item['notes']) ?>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <tr class="table-primary">
                                <td colspan="6" class="text-end"><strong>Total Amount:</strong></td>
                                <td><strong>$<?= number_format($order['total_amount'], 2) ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Notes -->
        <?php if ($order['notes']): ?>
        <div class="info-card">
            <h6 class="mb-3"><i class="bi bi-sticky me-2"></i>Notes</h6>
            <p class="mb-0"><?= nl2br(esc($order['notes'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between mt-4">
            <a href="<?= base_url('agency/orders') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Orders
            </a>
            <?php if (in_array($user['user_type'], ['admin', 'pharmacist']) && in_array($order['status'], ['draft', 'pending'])): ?>
                <a href="<?= base_url('agency/orders/edit/' . $order['id']) ?>" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>Edit Order
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

