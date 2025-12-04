    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center mb-4">
                        <div style="font-size: 2rem; margin-right: 10px;">🗑️</div>
                        <span style="font-weight: 700; font-size: 1.3rem; color: #10b981;">Bin Buddies</span>
                    </div>
                    <p class="text-light opacity-75 mb-4">
                        Keeping your bins fresh, clean, and worry-free. Professional eco-friendly bin cleaning services.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-light rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-4" style="color: #10b981;">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><a href="services.php" class="text-light text-decoration-none opacity-75">Services</a></li>
                        <li class="mb-3"><a href="pricing.php" class="text-light text-decoration-none opacity-75">Pricing</a></li>
                        <li class="mb-3"><a href="about.php" class="text-light text-decoration-none opacity-75">About Us</a></li>
                        <li class="mb-3"><a href="contact.php" class="text-light text-decoration-none opacity-75">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4" style="color: #10b981;">Service Area</h5>
                    <p class="text-light opacity-75">
                        <i class="bi bi-geo-alt-fill me-2" style="color: #10b981;"></i>
                        <?php echo defined('SERVICE_AREA') ? SERVICE_AREA : 'Henry County & Surrounding Areas'; ?>
                    </p>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-4" style="color: #10b981;">Contact</h5>
                    <p class="text-light opacity-75 mb-2">
                        <i class="bi bi-envelope-fill me-2" style="color: #10b981;"></i>
                        <?php echo defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'info@binbuddies.com'; ?>
                    </p>
                    <p class="text-light opacity-75">
                        <i class="bi bi-telephone-fill me-2" style="color: #10b981;"></i>
                        (555) 123-4567
                    </p>
                </div>
            </div>
            
            <hr class="my-4 border-secondary">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-light opacity-75 mb-0">
                        &copy; <?php echo date('Y'); ?> Bin Buddies. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <a href="#" class="text-light text-decoration-none me-3 opacity-75">Privacy Policy</a>
                    <a href="#" class="text-light text-decoration-none opacity-75">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>