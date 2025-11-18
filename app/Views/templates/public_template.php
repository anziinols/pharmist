<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?? 'Pharmist - Pharmaceutical Management System' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('public/assets/images/pharmist_icon.ico') ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            /* Primary pharmaceutical color scheme - will be updated based on logo */
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #212529;

            /* Custom pharmaceutical theme colors */
            --pharma-primary: #2c5f8d;
            --pharma-secondary: #4a90c2;
            --pharma-accent: #6bbf59;
            --pharma-light: #e8f4f8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        /* Spinner overlay */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .spinner-overlay.active {
            display: flex;
        }

        .spinner-border-custom {
            width: 3rem;
            height: 3rem;
            border-width: 0.3em;
        }

        /* Select2 custom styling */
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
        }

        /* DataTables custom styling */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        /* Header styling */
        .navbar-brand img {
            max-height: 50px;
        }

        /* Card hover effect */
        .card-hover:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Footer styling */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>

    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Spinner Overlay -->
    <div class="spinner-overlay" id="spinnerOverlay">
        <div class="spinner-border spinner-border-custom text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <img src="<?= base_url('public/assets/images/pharmist_logo.png') ?>" alt="Pharmist Logo" class="d-inline-block align-text-top">
                <span class="ms-2">Pharmist</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url() ?>">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('about') ?>">
                            <i class="bi bi-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('contact') ?>">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-2" href="<?= base_url('login') ?>">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Pharmist</h5>
                    <p>Pharmaceutical Management Information System</p>
                    <p class="mb-0">&copy; <?= date('Y') ?> Pharmist. All rights reserved.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url() ?>" class="text-white-50">Home</a></li>
                        <li><a href="<?= base_url('about') ?>" class="text-white-50">About</a></li>
                        <li><a href="<?= base_url('contact') ?>" class="text-white-50">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h5>Contact</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="bi bi-envelope"></i> info@pharmist.com</li>
                        <li><i class="bi bi-phone"></i> +1 234 567 8900</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Developed By</h5>
                    <a href="http://www.dakoiims.com" target="_blank">
                        <img src="<?= base_url('public/assets/images/dakoii-systems-logo.png') ?>"
                             alt="Dakoii Systems"
                             class="img-fluid mb-2"
                             style="max-width: 150px;">
                    </a>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="bi bi-globe"></i> <a href="http://www.dakoiims.com" target="_blank" class="text-white-50">www.dakoiims.com</a></li>
                        <li><i class="bi bi-envelope"></i> <a href="mailto:info@dakoiims.com" class="text-white-50">info@dakoiims.com</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-3 bg-secondary">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-white-50 mb-0 small">
                        Powered by
                        <a href="http://www.dakoiims.com" target="_blank" class="text-white-50">
                            <img src="<?= base_url('public/assets/images/dakoii-systems-logo.png') ?>"
                                 alt="Dakoii Systems"
                                 style="max-height: 20px; vertical-align: middle; margin: 0 5px;">
                            <strong>Dakoii Systems</strong>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        // Show spinner
        function showSpinner() {
            document.getElementById('spinnerOverlay').classList.add('active');
        }

        // Hide spinner
        function hideSpinner() {
            document.getElementById('spinnerOverlay').classList.remove('active');
        }

        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5'
            });
        });

        // SweetAlert2 helper functions
        function showSuccess(message, title = 'Success!') {
            Swal.fire({
                icon: 'success',
                title: title,
                text: message,
                showConfirmButton: true,
                timer: 3000
            });
        }

        function showError(message, title = 'Error!') {
            Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                showConfirmButton: true
            });
        }

        function showWarning(message, title = 'Warning!') {
            Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                showConfirmButton: true
            });
        }

        function showInfo(message, title = 'Info') {
            Swal.fire({
                icon: 'info',
                title: title,
                text: message,
                showConfirmButton: true
            });
        }

        function confirmAction(message, callback, title = 'Are you sure?') {
            Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    callback();
                }
            });
        }
    </script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
