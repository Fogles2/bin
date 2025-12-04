<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

$page_title = 'Home';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-gradient py-5 position-relative overflow-hidden">
    <div class="hero-pattern"></div>
    <div class="container py-5 position-relative" style="z-index: 10;">
        <div class="row align-items-center" style="min-height: 50vh;">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-2 fw-bold mb-4">
                    Fresh Bins. Happy Homes. 🏡
                </h1>
                <p class="lead fs-3 mb-5" style="opacity: 0.95;">
                    Eco-friendly bin cleaning & bin move service you can count on
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="booking.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold shadow-lg">
                        <i class="bi bi-calendar-check me-2"></i>Get Started
                    </a>
                    <a href="services.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-arrow-right-circle me-2"></i>Our Services
                    </a>
                </div>
                
                <!-- Trust Badges -->
                <div class="row g-4 mt-5">
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-4" style="backdrop-filter: blur(10px);">
                            <i class="bi bi-shield-check text-white fs-1 mb-2"></i>
                            <h5 class="text-white fw-bold">100% Eco-Friendly</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-4" style="backdrop-filter: blur(10px);">
                            <i class="bi bi-people text-white fs-1 mb-2"></i>
                            <h5 class="text-white fw-bold">500+ Happy Customers</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-4" style="backdrop-filter: blur(10px);">
                            <i class="bi bi-star-fill text-white fs-1 mb-2"></i>
                            <h5 class="text-white fw-bold">5-Star Service</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-trash3" style="font-size: 4rem; color: #10b981;"></i>
                        <h3 class="card-title fw-bold my-3">Bin Cleaning</h3>
                        <p class="card-text text-muted">
                            Sparkling clean, odor-free bins using safe, eco-friendly products
                        </p>
                        <ul class="list-unstyled mt-4 text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Deep sanitization</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Deodorizing treatment</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Eco-friendly products</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 border-3" style="border-color: #10b981 !important; border-style: solid !important;">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge px-4 py-2" style="background-color: #10b981;">Most Popular</span>
                    </div>
                    <div class="card-body text-center p-5">
                        <i class="bi bi-lightning-charge" style="font-size: 4rem; color: #10b981;"></i>
                        <h3 class="card-title fw-bold my-3">Bin Move Service</h3>
                        <p class="card-text text-muted">
                            We move your bin to the curb and return it back safely after pickup
                        </p>
                        <ul class="list-unstyled mt-4 text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Scheduled pickup day service</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Safe return to storage spot</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Never miss trash day</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-leaf" style="font-size: 4rem; color: #10b981;"></i>
                        <h3 class="card-title fw-bold my-3">Eco-Friendly</h3>
                        <p class="card-text text-muted">
                            We use biodegradable cleaners and follow responsible disposal practices
                        </p>
                        <ul class="list-unstyled mt-4 text-start">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Biodegradable cleaners</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Water conservation</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Sustainable practices</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background-color: rgba(16, 185, 129, 0.2); color: #10b981;">Pricing</span>
            <h2 class="display-4 fw-bold mb-3">Simple, Transparent Pricing</h2>
            <p class="lead text-muted">Choose the plan that fits your needs</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- Standard Plan -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-trash" style="font-size: 3rem; color: #10b981;"></i>
                        </div>
                        <h3 class="card-title text-center fw-bold mb-4">Standard</h3>
                        <div class="text-center mb-4">
                            <span class="display-3 fw-bold" style="color: #10b981;">$25</span>
                            <span class="text-muted fs-5">/ month</span>
                        </div>
                        
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Monthly bin cleaning</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Bin move service (to curb & back)</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>1 bin included</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Eco-friendly products</span>
                            </li>
                        </ul>
                        
                        <div class="alert alert-info border-0 mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <small>Service begins the following week after payment is made</small>
                        </div>
                        
                        <a href="booking.php?plan=standard" class="btn btn-outline-primary btn-lg w-100" style="border-color: #10b981; color: #10b981;">
                            Choose Standard
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Premium Plan -->
            <div class="col-lg-5">
                <div class="card shadow-lg h-100 position-relative" style="border: 3px solid #10b981;">
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge px-4 py-2" style="background-color: #10b981;">
                            <i class="bi bi-star-fill me-1"></i>Most Popular
                        </span>
                    </div>
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-trash-fill" style="font-size: 3rem; color: #10b981;"></i>
                        </div>
                        <h3 class="card-title text-center fw-bold mb-4">Premium</h3>
                        <div class="text-center mb-4">
                            <span class="display-3 fw-bold" style="color: #10b981;">$50</span>
                            <span class="text-muted fs-5">/ month</span>
                        </div>
                        
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Monthly bin cleaning</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Bin move service (to curb & back)</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span>Bin deodorizer for extra freshness</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <span class="fw-bold">Service for up to 2 bins</span>
                            </li>
                        </ul>
                        
                        <div class="alert alert-success border-0 mb-4">
                            <i class="bi bi-star-fill me-2"></i>
                            <small>Service begins the following week after payment is made</small>
                        </div>
                        
                        <a href="booking.php?plan=premium" class="btn btn-lg w-100 text-white" style="background-color: #10b981; border-color: #10b981;">
                            Choose Premium
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="hero-gradient py-5">
    <div class="container py-5">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h2 class="display-4 fw-bold mb-4">Ready to Get Started?</h2>
                <p class="lead mb-5" style="opacity: 0.95;">
                    Join hundreds of satisfied customers enjoying fresh, clean bins
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="booking.php" class="btn btn-light btn-lg px-5 py-3 fw-semibold shadow-lg">
                        <i class="bi bi-calendar-check me-2"></i>Book Your Service
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-telephone me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>