<?php
session_start();
include 'includes/config.php';

$page_title = 'Book Service';
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $plan = htmlspecialchars($_POST['plan']);
    $notes = htmlspecialchars($_POST['notes']);
    
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, address, plan, notes, created_at) 
                                VALUES (:name, :email, :phone, :address, :plan, :notes, NOW())");
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':plan', $plan);
        $stmt->bindParam(':notes', $notes);
        
        $stmt->execute();
        
        $success_message = "Booking submitted successfully! We'll contact you within 24 hours.";
        
        // Send email notification
        $to = ADMIN_EMAIL;
        $subject = "New Booking - " . $name;
        $message = "New booking received:

Name: $name
Email: $email
Phone: $phone
Address: $address
Plan: $plan
Notes: $notes";
        mail($to, $subject, $message);
        
    } catch(PDOException $e) {
        $error_message = "Error submitting booking. Please try again.";
        error_log($e->getMessage());
    }
}

$selected_plan = isset($_GET['plan']) ? $_GET['plan'] : 'standard';

include 'includes/header.php';
?>

<section class="hero-gradient py-5">
    <div class="container py-4">
        <div class="text-center text-white">
            <h1 class="display-3 fw-bold mb-3">Book Your Service</h1>
            <p class="lead">Service begins the following week after payment is made</p>
        </div>
    </div>
</section>

<section class="py-5 bg-light dark:bg-gray-800">
    <div class="container py-5">
        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm dark:bg-gray-700">
                    <div class="card-body p-5">
                        <h2 class="card-title mb-4 dark:text-white">
                            <i class="bi bi-person-fill text-primary me-2"></i>Your Information
                        </h2>
                        
                        <form method="POST" action="" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold dark:text-gray-300">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold dark:text-gray-300">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold dark:text-gray-300">
                                        Phone Number <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control form-control-lg" id="phone" name="phone" required>
                                    <div class="invalid-feedback">Please enter your phone number.</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="plan" class="form-label fw-semibold dark:text-gray-300">
                                        Select Plan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg" id="plan" name="plan" required>
                                        <option value="standard" <?php echo $selected_plan == 'standard' ? 'selected' : ''; ?>>
                                            Standard - $25/month
                                        </option>
                                        <option value="premium" <?php echo $selected_plan == 'premium' ? 'selected' : ''; ?>>
                                            Premium - $50/month
                                        </option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label for="address" class="form-label fw-semibold dark:text-gray-300">
                                        Service Address <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control form-control-lg" id="address" name="address" rows="3" required></textarea>
                                    <div class="invalid-feedback">Please enter your service address.</div>
                                </div>
                                
                                <div class="col-12">
                                    <label for="notes" class="form-label fw-semibold dark:text-gray-300">
                                        Additional Notes
                                    </label>
                                    <textarea class="form-control form-control-lg" id="notes" name="notes" rows="4"></textarea>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                        <i class="bi bi-check-circle me-2"></i>Submit Booking
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4 dark:bg-gray-700">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 dark:text-white">
                            <i class="bi bi-list-check text-primary me-2"></i>What Happens Next?
                        </h5>
                        <ol class="ps-3 dark:text-gray-300">
                            <li class="mb-2">Submit your booking request</li>
                            <li class="mb-2">We'll contact you within 24 hours</li>
                            <li class="mb-2">Complete payment setup</li>
                            <li>Service starts the following week</li>
                        </ol>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mb-4 dark:bg-gray-700">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 dark:text-white">
                            <i class="bi bi-geo-alt-fill text-primary me-2"></i>Service Area
                        </h5>
                        <p class="mb-0 dark:text-gray-300"><?php echo SERVICE_AREA; ?></p>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm dark:bg-gray-700">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 dark:text-white">
                            <i class="bi bi-question-circle text-primary me-2"></i>Need Help?
                        </h5>
                        <p class="mb-2 dark:text-gray-300">
                            <i class="bi bi-telephone-fill text-primary me-2"></i>(555) 123-4567
                        </p>
                        <p class="mb-0 dark:text-gray-300">
                            <i class="bi bi-envelope-fill text-primary me-2"></i><?php echo ADMIN_EMAIL; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>