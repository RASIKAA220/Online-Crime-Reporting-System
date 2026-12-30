<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = "Home";
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section rounded-4 p-4 p-md-5 text-white mb-5 shadow">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-danger px-3 py-2 mb-3">
                <i class="fas fa-shield-alt me-1"></i> OFFICIAL CRIME REPORTING SYSTEM
            </span>
            <h1 class="display-4 fw-bold mb-3">Report Crimes.<br>Protect Communities.</h1>
            <p class="lead text-light opacity-75 mb-4">
                Join our secured network of citizens working together to fight crime. Report incidents, track investigations in real-time, and contribute to a safer society.
            </p>
            <div class="d-flex flex-wrap gap-3 mb-4">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?php echo SITE_URL; ?>admin/dashboard.php" class="btn btn-danger btn-lg fw-bold px-4">
                            <i class="fas fa-tachometer-alt me-2"></i>GO TO ADMIN DASHBOARD
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>user/file_complaint.php" class="btn btn-danger btn-lg fw-bold px-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>REPORT CRIME NOW
                        </a>
                        <a href="<?php echo SITE_URL; ?>user/dashboard.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-list me-2"></i>MY DASHBOARD
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>user/file_complaint.php" class="btn btn-danger btn-lg fw-bold px-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>REPORT CRIME NOW
                    </a>
                    <a href="<?php echo SITE_URL; ?>login.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>OFFICER / USER LOGIN
                    </a>
                <?php endif; ?>
            </div>
            <div class="row g-3 text-center mt-2">
                <div class="col-4">
                    <div class="stat-box p-3 rounded-3">
                        <h3 class="fw-bold mb-0">24/7</h3>
                        <small class="text-light opacity-75">OPERATIONS</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-box p-3 rounded-3">
                        <h3 class="fw-bold mb-0">100%</h3>
                        <small class="text-light opacity-75">CONFIDENTIAL</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-box p-3 rounded-3">
                        <h3 class="fw-bold mb-0">24H</h3>
                        <small class="text-light opacity-75">RESPONSE</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <div class="hero-card p-4 rounded-4 bg-white text-dark shadow-lg d-inline-block">
                <div class="mb-3">
                    <i class="fas fa-shield-halved fa-5x text-danger"></i>
                </div>
                <h4 class="fw-bold text-danger mb-2">CRIME STOP</h4>
                <div class="d-flex flex-column gap-2 text-start small">
                    <div class="p-2 bg-light rounded border">
                        <i class="fas fa-check-circle text-success me-2"></i>Verified Case Tracking
                    </div>
                    <div class="p-2 bg-light rounded border">
                        <i class="fas fa-lock text-primary me-2"></i>Protected &amp; Encrypted Data
                    </div>
                    <div class="p-2 bg-light rounded border">
                        <i class="fas fa-sync-alt text-warning me-2"></i>Live Investigation Updates
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="text-danger mb-3"><i class="fas fa-file-signature fa-3x"></i></div>
                <h5 class="fw-bold">Easy Online Filing</h5>
                <p class="text-muted small mb-0">Submit crime complaints from anywhere, anytime without waiting in long queues at a police station.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="text-primary mb-3"><i class="fas fa-search-location fa-3x"></i></div>
                <h5 class="fw-bold">Real-Time Tracking</h5>
                <p class="text-muted small mb-0">Track your complaint using your unique Case Number from Filed to Under Review, Investigating, and Resolved.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="text-success mb-3"><i class="fas fa-user-shield fa-3x"></i></div>
                <h5 class="fw-bold">Officer Updates &amp; Audit</h5>
                <p class="text-muted small mb-0">Receive transparent timeline updates from assigned officers with full audit logging for security.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
