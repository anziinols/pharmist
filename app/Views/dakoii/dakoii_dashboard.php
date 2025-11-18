<?php
$this->extend('dakoii/dakoii_template');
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
            <i class="bi bi-shield-lock-fill" style="font-size: 4rem; opacity: 0.3;"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-gradient text-white">
                <i class="bi bi-building"></i>
            </div>
            <h3 class="mb-1"><?= $total_agencies ?? 0 ?></h3>
            <p class="text-muted mb-0">Total Agencies</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success bg-gradient text-white">
                <i class="bi bi-people"></i>
            </div>
            <h3 class="mb-1"><?= $total_admin_users ?? 0 ?></h3>
            <p class="text-muted mb-0">Agency Admins</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-info bg-gradient text-white">
                <i class="bi bi-check-circle"></i>
            </div>
            <h3 class="mb-1"><?= $active_agencies ?? 0 ?></h3>
            <p class="text-muted mb-0">Active Agencies</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning bg-gradient text-white">
                <i class="bi bi-clock-history"></i>
            </div>
            <h3 class="mb-1">0</h3>
            <p class="text-muted mb-0">Recent Activities</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-lightning-charge-fill text-warning me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="<?= base_url('dakoii/agencies/create') ?>" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-plus-circle me-2"></i> Create Agency
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?= base_url('dakoii/admin-users/create') ?>" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-person-plus me-2"></i> Add Admin User
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-file-earmark-text me-2"></i> View Reports
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-outline-secondary w-100 py-3">
                            <i class="bi bi-gear me-2"></i> System Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history text-info me-2"></i>
                    Recent Activities
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">No recent activities to display</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>
