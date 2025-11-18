<?php
$this->extend('agency/agency_template');
$this->section('content');
?>

<!-- Welcome Card -->
<div class="welcome-card">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="mb-2">Welcome back, <?= esc($user['first_name']) ?>!</h2>
            <p class="mb-0 opacity-75">
                <i class="bi bi-calendar3 me-2"></i><?= date('l, F j, Y') ?>
            </p>
        </div>
        <div class="col-md-4 text-end">
            <i class="bi bi-clipboard2-pulse-fill" style="font-size: 4rem; opacity: 0.3;"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-gradient text-white">
                <i class="bi bi-geo-alt"></i>
            </div>
            <h3 class="mb-1">0</h3>
            <p class="text-muted mb-0">Facilities</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success bg-gradient text-white">
                <i class="bi bi-people"></i>
            </div>
            <h3 class="mb-1">0</h3>
            <p class="text-muted mb-0">Active Users</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-info bg-gradient text-white">
                <i class="bi bi-box-seam"></i>
            </div>
            <h3 class="mb-1">0</h3>
            <p class="text-muted mb-0">Inventory Items</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning bg-gradient text-white">
                <i class="bi bi-cart"></i>
            </div>
            <h3 class="mb-1">0</h3>
            <p class="text-muted mb-0">Pending Orders</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-lightning-charge-fill text-primary me-2"></i>Quick Actions
                </h5>
                <div class="row g-3">
                    <?php if (in_array($user['user_type'], ['admin'])): ?>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-person-plus d-block mb-2" style="font-size: 2rem;"></i>
                                Add User
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-building-add d-block mb-2" style="font-size: 2rem;"></i>
                                Add Facility
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($user['user_type'], ['admin', 'pharmacist'])): ?>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-plus-circle d-block mb-2" style="font-size: 2rem;"></i>
                                New Order
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-warning w-100 py-3">
                                <i class="bi bi-capsule d-block mb-2" style="font-size: 2rem;"></i>
                                Dispense
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (in_array($user['user_type'], ['doctor'])): ?>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-info w-100 py-3">
                                <i class="bi bi-search d-block mb-2" style="font-size: 2rem;"></i>
                                Search Inventory
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="col-md-3">
                        <a href="#" class="btn btn-outline-secondary w-100 py-3">
                            <i class="bi bi-file-earmark-bar-graph d-block mb-2" style="font-size: 2rem;"></i>
                            View Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-clock-history text-primary me-2"></i>Recent Activity
                </h5>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No recent activity to display</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>

