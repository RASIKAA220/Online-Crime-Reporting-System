</main>

<footer class="bg-dark text-light pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-3"><i class="fas fa-shield-alt text-danger me-2"></i>Crime Reporting System</h5>
                <p class="text-secondary small">
                    A secure and efficient platform designed to help citizens report crimes and track complaints with complete confidentiality and protection.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h6 class="fw-bold text-white mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>index.php" class="text-secondary text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>register.php" class="text-secondary text-decoration-none">Register</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>login.php" class="text-secondary text-decoration-none">Login</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3">Services</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>user/file_complaint.php" class="text-secondary text-decoration-none">File Complaint</a></li>
                    <li class="mb-2"><a href="<?php echo SITE_URL; ?>user/my_complaints.php" class="text-secondary text-decoration-none">Track Status</a></li>
                    <li class="mb-2"><span class="text-secondary">Emergency Help: 112</span></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3">Contact Information</h6>
                <ul class="list-unstyled small text-secondary">
                    <li class="mb-2"><i class="fas fa-map-marker-alt text-danger me-2"></i>Wagholi, Pune - 412207</li>
                    <li class="mb-2"><i class="fas fa-phone text-danger me-2"></i>Emergency: 112 | Helpline: 1800-11-4000</li>
                    <li class="mb-2"><i class="fas fa-envelope text-danger me-2"></i>support@crimereport.gov.in</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="text-center text-secondary small">
            &copy; <?php echo date('Y'); ?> Online Crime Reporting System. All rights reserved.
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
</body>
</html>
