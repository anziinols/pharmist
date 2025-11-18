<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= $title ?? 'Dashboard - Agency Portal' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/assets/images/pharmist_icon.ico') ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --pharma-primary: #2c5f8d;
            --pharma-secondary: #4a90c2;
            --pharma-accent: #6bbf59;
            --pharma-light: #e8f4f8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(135deg, var(--pharma-primary) 0%, var(--pharma-secondary) 100%);
            color: white;
            padding: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            background: rgba(0, 0, 0, 0.2);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header img {
            max-width: 80px;
            max-height: 80px;
            margin-bottom: 0.5rem;
            border-radius: 10px;
            background: white;
            padding: 5px;
            object-fit: contain;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--pharma-accent);
        }

        .sidebar-menu a i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 20px;
        }

        /* Mobile Menu Toggle Button */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 56px;
            height: 56px;
            background: var(--pharma-primary);
            color: white;
            border: none;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            z-index: 1001;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .mobile-menu-toggle:hover {
            background: var(--pharma-secondary);
            transform: scale(1.05);
        }

        .mobile-menu-toggle:active {
            transform: scale(0.95);
        }

        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .sidebar-overlay.active {
            opacity: 1;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 260px;
            padding: 0;
            min-height: 100vh;
            transition: margin-left 0.3s ease-in-out;
        }

        .top-navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 998;
        }

        .top-navbar .navbar-brand {
            display: none;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--pharma-primary);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--pharma-primary);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .content-area {
            padding: 2rem;
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--pharma-primary) 0%, var(--pharma-secondary) 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .card {
            border-radius: 15px;
        }

        .form-label {
            font-weight: 500;
        }

        .required-field::after {
            content: " *";
            color: var(--pharma-accent);
        }

        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .dropdown-toggle::after {
            margin-left: 0.5rem;
        }

        .badge-user-type {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
            font-weight: 500;
        }

        /* Tablet Responsive Styles */
        @media (max-width: 992px) {
            .content-area {
                padding: 1.5rem;
            }

            .top-navbar {
                padding: 1rem 1.5rem;
            }
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            /* Hide sidebar by default on mobile */
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            /* Show mobile menu toggle */
            .mobile-menu-toggle {
                display: flex;
            }

            /* Show sidebar overlay when active */
            .sidebar-overlay.active {
                display: block;
            }

            /* Remove left margin from main content */
            .main-content {
                margin-left: 0;
            }

            /* Show brand/logo in navbar on mobile */
            .top-navbar .navbar-brand {
                display: flex;
            }

            /* Adjust navbar padding */
            .top-navbar {
                padding: 0.875rem 1rem;
            }

            /* Adjust content area padding */
            .content-area {
                padding: 1rem;
            }

            /* Responsive navbar heading */
            .top-navbar > div h4 {
                font-size: 1.1rem;
            }

            .top-navbar > div small {
                font-size: 0.75rem;
            }

            /* Adjust user menu */
            .user-menu .btn span:not(.badge):not(.user-avatar) {
                display: none;
            }

            .user-menu .dropdown-toggle::after {
                display: none;
            }

            /* Responsive cards */
            .welcome-card {
                padding: 1.5rem;
            }

            .welcome-card h2 {
                font-size: 1.5rem;
            }

            .stat-card {
                padding: 1.25rem;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }

            /* Responsive quick actions */
            .card-body .row.g-3 .col-md-3 {
                margin-bottom: 0.5rem;
            }
        }

        /* Small Mobile Responsive Styles */
        @media (max-width: 576px) {
            .top-navbar {
                padding: 0.75rem 0.875rem;
            }

            .content-area {
                padding: 0.875rem;
            }

            .welcome-card {
                padding: 1.25rem;
            }

            .welcome-card h2 {
                font-size: 1.25rem;
            }

            .stat-card h3 {
                font-size: 1.5rem;
            }

            .badge-user-type {
                display: none;
            }

            .mobile-menu-toggle {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
        }
    </style>
    
    <?= $this->renderSection('extra_css') ?>
</head>
<body>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <?php if (!empty($agency['logo'])): ?>
                <img src="<?= base_url($agency['logo']) ?>" 
                     alt="<?= esc($agency['name']) ?>"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <?php endif; ?>
            <i class="bi bi-building" style="font-size: 3rem; <?= !empty($agency['logo']) ? 'display:none;' : '' ?>"></i>
            <h5 class="mb-0 mt-2"><?= esc($agency['name']) ?></h5>
            <small class="opacity-75"><?= esc($agency['agency_code']) ?></small>
        </div>

        <div class="sidebar-menu">
            <a href="<?= base_url('dashboard') ?>" class="<?= ($active_menu ?? '') == 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <?php if (in_array($user['user_type'], ['admin'])): ?>
                <a href="<?= base_url('agency/users') ?>" class="<?= ($active_menu ?? '') == 'users' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Users Management
                </a>
                <a href="<?= base_url('agency/facilities') ?>" class="<?= ($active_menu ?? '') == 'facilities' ? 'active' : '' ?>">
                    <i class="bi bi-hospital"></i> Facilities
                </a>
                <a href="#" class="<?= ($active_menu ?? '') == 'facility_groupings' ? 'active' : '' ?>">
                    <i class="bi bi-collection"></i> Facility Groupings
                </a>
            <?php endif; ?>
            
            <?php if (in_array($user['user_type'], ['admin', 'pharmacist'])): ?>
                <a href="#" class="<?= ($active_menu ?? '') == 'inventory' ? 'active' : '' ?>">
                    <i class="bi bi-box-seam"></i> Inventory
                </a>
                <a href="<?= base_url('agency/orders') ?>" class="<?= ($active_menu ?? '') == 'orders' ? 'active' : '' ?>">
                    <i class="bi bi-cart"></i> Orders
                </a>
                <a href="#" class="<?= ($active_menu ?? '') == 'dispensary' ? 'active' : '' ?>">
                    <i class="bi bi-capsule"></i> Dispensary
                </a>
            <?php endif; ?>
            
            <?php if (in_array($user['user_type'], ['doctor'])): ?>
                <a href="#" class="<?= ($active_menu ?? '') == 'view_inventory' ? 'active' : '' ?>">
                    <i class="bi bi-eye"></i> View Inventory
                </a>
            <?php endif; ?>
            
            <?php if (in_array($user['user_type'], ['admin', 'management'])): ?>
                <a href="#" class="<?= ($active_menu ?? '') == 'reports' ? 'active' : '' ?>">
                    <i class="bi bi-graph-up"></i> Reports & Analytics
                </a>
            <?php endif; ?>
            
            <a href="#" class="<?= ($active_menu ?? '') == 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div>
                <div class="navbar-brand">
                    <i class="bi bi-building"></i>
                    <span><?= esc($agency['name']) ?></span>
                </div>
                <h4 class="mb-0"><?= $page_heading ?? 'Dashboard' ?></h4>
                <small class="text-muted"><?= $page_subheading ?? 'Welcome to Agency Portal' ?></small>
            </div>

            <div class="user-menu">
                <?php if (!empty(session()->get('facility_name'))): ?>
                    <div class="facility-badge me-3 d-none d-md-block">
                        <span class="badge bg-success" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                            <i class="bi bi-hospital me-1"></i>
                            <?= esc(session()->get('facility_name')) ?>
                        </span>
                    </div>
                <?php endif; ?>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar d-inline-flex">
                            <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                        </div>
                        <span class="ms-2"><?= esc($user['first_name']) ?> <?= esc($user['last_name']) ?></span>
                        <span class="badge bg-primary badge-user-type ms-2"><?= ucfirst($user['user_type']) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-header">
                            <strong><?= esc($user['email']) ?></strong>
                            <?php if (!empty(session()->get('facility_name'))): ?>
                                <div class="text-muted mt-1" style="font-size: 0.8rem;">
                                    <i class="bi bi-hospital"></i> <?= esc(session()->get('facility_name')) ?>
                                </div>
                            <?php endif; ?>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Mobile Menu Toggle Button -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
        <i class="bi bi-list"></i>
    </button>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // CSRF Token refresh for AJAX
        function refreshCSRFToken() {
            $.ajax({
                url: '<?= base_url('get-csrf-token') ?>',
                type: 'GET',
                success: function(data) {
                    if (data.token) {
                        $('meta[name="csrf-token"]').attr('content', data.token);
                        $('input[name="<?= csrf_token() ?>"]').val(data.token);
                    }
                }
            });
        }

        // Mobile Sidebar Toggle Functionality
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const sidebarOverlay = $('#sidebarOverlay');
            const mobileMenuToggle = $('#mobileMenuToggle');

            // Toggle sidebar on button click
            mobileMenuToggle.on('click', function() {
                toggleSidebar();
            });

            // Close sidebar when overlay is clicked
            sidebarOverlay.on('click', function() {
                closeSidebar();
            });

            // Close sidebar when menu item is clicked on mobile
            $('.sidebar-menu a').on('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });

            // Toggle sidebar function
            function toggleSidebar() {
                sidebar.toggleClass('active');
                sidebarOverlay.toggleClass('active');
                
                // Change icon between menu and close
                const icon = mobileMenuToggle.find('i');
                if (sidebar.hasClass('active')) {
                    icon.removeClass('bi-list').addClass('bi-x');
                } else {
                    icon.removeClass('bi-x').addClass('bi-list');
                }
            }

            // Close sidebar function
            function closeSidebar() {
                sidebar.removeClass('active');
                sidebarOverlay.removeClass('active');
                mobileMenuToggle.find('i').removeClass('bi-x').addClass('bi-list');
            }

            // Close sidebar on window resize to desktop
            $(window).on('resize', function() {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });

            // Prevent body scroll when sidebar is open on mobile
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'class') {
                        if (sidebar.hasClass('active') && window.innerWidth <= 768) {
                            $('body').css('overflow', 'hidden');
                        } else {
                            $('body').css('overflow', '');
                        }
                    }
                });
            });

            observer.observe(sidebar[0], { attributes: true });
        });
    </script>

    <?= $this->renderSection('extra_js') ?>

</body>
</html>

