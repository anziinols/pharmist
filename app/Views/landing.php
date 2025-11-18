<?= $this->extend('templates/public_template') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(135deg, #2c5f8d 0%, #4a90c2 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-6 text-white">
                <h1 class="display-4 fw-bold mb-4">Welcome to Pharmist</h1>
                <p class="lead mb-4">
                    A comprehensive Pharmaceutical Management Information System designed to streamline
                    your pharmacy operations, inventory management, and patient care services.
                </p>
                <div class="mb-4">
                    <h5 class="mb-3"><i class="bi bi-check-circle-fill me-2"></i>Key Benefits:</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-arrow-right-circle me-2"></i>Real-time Inventory Management</li>
                        <li class="mb-2"><i class="bi bi-arrow-right-circle me-2"></i>Prescription Processing</li>
                        <li class="mb-2"><i class="bi bi-arrow-right-circle me-2"></i>Comprehensive Reporting</li>
                        <li class="mb-2"><i class="bi bi-arrow-right-circle me-2"></i>Secure & Compliant</li>
                    </ul>
                </div>
                <div class="d-grid gap-2 d-md-flex">
                    <a href="<?= base_url('about') ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="login-icon bg-primary text-white rounded-circle mx-auto mb-3" 
                                 style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-arrow-in-right" style="font-size: 2rem;"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Sign In</h3>
                            <p class="text-muted mb-0">Access your Pharmist account</p>
                        </div>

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

                        <form action="<?= base_url('login') ?>" method="POST" id="loginForm">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">
                                    <i class="bi bi-person-circle me-1"></i> Username or Email
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg" 
                                       id="username" 
                                       name="username"
                                       placeholder="Enter your username or email"
                                       value="<?= old('username') ?>"
                                       required
                                       autofocus
                                       style="border-radius: 10px;">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock-fill me-1"></i> Password
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control form-control-lg" 
                                           id="password" 
                                           name="password"
                                           placeholder="Enter your password"
                                           required
                                           style="border-radius: 10px 0 0 10px; border-right: none;">
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            id="togglePassword"
                                            style="border-radius: 0 10px 10px 0; border-left: none;">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>
                                <a href="<?= base_url('forgot-password') ?>" class="text-decoration-none small">
                                    Forgot Password?
                                </a>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100" id="loginBtn"
                                    style="border-radius: 10px;">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">
                                Don't have an account? 
                                <a href="<?= base_url('register') ?>" class="text-primary text-decoration-none fw-semibold">
                                    Sign Up
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Key Features</h2>
            <p class="lead text-muted">Powerful tools to manage your pharmaceutical operations</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-primary bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-capsule" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Inventory Management</h4>
                        <p class="card-text text-muted">
                            Track and manage pharmaceutical inventory with real-time stock levels,
                            expiration dates, and automated reorder alerts.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-success bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-file-medical" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Prescription Management</h4>
                        <p class="card-text text-muted">
                            Efficiently process prescriptions, verify drug interactions, and maintain
                            complete medication history for patients.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-info bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-people" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Patient Records</h4>
                        <p class="card-text text-muted">
                            Maintain comprehensive patient profiles with medication history, allergies,
                            and prescription records.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-warning bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-graph-up" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Sales & Reporting</h4>
                        <p class="card-text text-muted">
                            Generate detailed sales reports, track revenue, and analyze business
                            performance with comprehensive analytics.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-danger bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-shield-check" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Compliance & Security</h4>
                        <p class="card-text text-muted">
                            Ensure regulatory compliance with built-in security features and
                            audit trails for all transactions.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon bg-secondary bg-gradient text-white rounded-circle mx-auto mb-3"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">Automated Alerts</h4>
                        <p class="card-text text-muted">
                            Receive notifications for low stock, expiring medications, and
                            prescription refill reminders.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Why Choose Pharmist?</h2>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>User-Friendly Interface:</strong> Intuitive design for easy navigation and quick access
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>Real-Time Updates:</strong> Instant synchronization across all modules
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>Comprehensive Reporting:</strong> Detailed analytics and customizable reports
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>Secure Data Management:</strong> Advanced encryption and backup systems
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <strong>24/7 Support:</strong> Dedicated customer support team
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h4 class="card-title mb-4">Get Started Today</h4>
                        <form id="contactForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-send"></i> Request Information
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="statistics-section py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-primary">1000+</h2>
                    <p class="text-muted">Active Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-success">500+</h2>
                    <p class="text-muted">Pharmacies</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-info">50K+</h2>
                    <p class="text-muted">Prescriptions Processed</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-warning">99.9%</h2>
                    <p class="text-muted">Uptime</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->section('scripts') ?>
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        }
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Form submission handling with loading state
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Signing In...';
        btn.disabled = true;
    });

    // Handle contact form submission
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            showSpinner();

            // Simulate form submission
            setTimeout(function() {
                hideSpinner();
                showSuccess('Thank you for your interest! We will contact you soon.');
                contactForm.reset();
            }, 1500);
        });
    }
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
