<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<?= $this->section('extra_css'); ?>
<style>
    .order-status-badge {
        font-size: 0.875rem;
        padding: 0.35rem 0.65rem;
    }
</style>
<?= $this->endSection(); ?>

<!-- Statistics Row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-cart" style="font-size: 2.5rem; color: var(--pharma-primary);"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Orders</h6>
                        <h2 class="mb-0" style="color: var(--pharma-primary);"><?= $stats['total_orders'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-hourglass-split" style="font-size: 2.5rem; color: #ffc107;"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Pending Orders</h6>
                        <h2 class="mb-0" style="color: #ffc107;"><?= $stats['pending_orders'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Received Orders</h6>
                        <h2 class="mb-0" style="color: #28a745;"><?= $stats['received_orders'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-currency-dollar" style="font-size: 2.5rem; color: #17a2b8;"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Amount</h6>
                        <h2 class="mb-0" style="color: #17a2b8;">$<?= number_format($stats['total_amount'], 2) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="bi bi-cart text-primary me-2"></i>
                    Orders Management
                </h5>
            </div>
            <?php if (in_array($user['user_type'], ['admin', 'pharmacist'])): ?>
            <div class="col-md-6 text-end">
                <a href="<?= base_url('agency/orders/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Create New Order
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($orders)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0">No orders found. <?= in_array($user['user_type'], ['admin', 'pharmacist']) ? 'Click the button above to create one.' : '' ?></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="ordersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order Number</th>
                            <th>Facility</th>
                            <th>Supplier</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $index => $order): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= esc($order['order_number']) ?></strong></td>
                                <td><?= esc($order['facility_name']) ?></td>
                                <td><?= esc($order['supplier_name']) ?></td>
                                <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                                <td>$<?= number_format($order['total_amount'], 2) ?></td>
                                <td>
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
                                    <span class="badge bg-<?= $color ?> order-status-badge"><?= ucfirst($order['status']) ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('agency/orders/view/' . $order['id']) ?>" 
                                           class="btn btn-outline-info" 
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (in_array($user['user_type'], ['admin', 'pharmacist']) && in_array($order['status'], ['draft', 'pending'])): ?>
                                        <a href="<?= base_url('agency/orders/edit/' . $order['id']) ?>" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php if (in_array($user['user_type'], ['admin', 'pharmacist']) && $order['status'] === 'draft'): ?>
                                        <button onclick="deleteOrder(<?= $order['id'] ?>)" 
                                                class="btn btn-outline-danger" 
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('extra_js'); ?>
<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            responsive: true,
            order: [[0, 'asc']],
            pageLength: 10,
            language: {
                search: "Search orders:",
                lengthMenu: "Show _MENU_ orders per page",
                info: "Showing _START_ to _END_ of _TOTAL_ orders",
                infoEmpty: "No orders available",
                zeroRecords: "No matching orders found"
            }
        });
    });

    // Delete order function
    function deleteOrder(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('<?= base_url('agency/orders/delete/') ?>' + id, {
                    method: 'DELETE',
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
                            title: 'Deleted!',
                            text: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: data.message
                        });
                    }
                    // Refresh CSRF token
                    refreshCSRFToken();
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while deleting the order'
                    });
                });
            }
        });
    }
</script>
<?php $this->endSection(); ?>

