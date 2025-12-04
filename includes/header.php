<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Bin Buddies - Fresh Bins. Happy Homes.</title>
    <meta name="description" content="Eco-friendly bin cleaning and bin move service for Henry County & surrounding areas">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981',
                        'primary-dark': '#059669',
                        'primary-light': '#34d399',
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white dark:bg-gray-900 transition-colors duration-300">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
        <div class="container-fluid px-4 lg:px-8">
            <a class="navbar-brand" href="index.php">
                <img src="assets/images/logo.png" alt="Bin Buddies Logo" class="logo-img h-16 transition-transform hover:scale-105">
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-gray-700 dark:text-gray-300 hover:text-primary" href="index.php">
                            <i class="bi bi-house-door me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-gray-700 dark:text-gray-300 hover:text-primary" href="services.php">
                            <i class="bi bi-recycle me-1"></i> Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-gray-700 dark:text-gray-300 hover:text-primary" href="pricing.php">
                            <i class="bi bi-tag me-1"></i> Pricing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-gray-700 dark:text-gray-300 hover:text-primary" href="about.php">
                            <i class="bi bi-info-circle me-1"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-gray-700 dark:text-gray-300 hover:text-primary" href="contact.php">
                            <i class="bi bi-envelope me-1"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <button onclick="toggleDarkMode()" class="btn btn-outline-secondary rounded-circle p-2" aria-label="Toggle dark mode">
                            <i class="bi bi-moon-stars theme-icon"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a href="booking.php" class="btn btn-primary text-white fw-semibold px-4 shadow-sm hover:shadow-md transition-all">
                            <i class="bi bi-calendar-check me-2"></i>Book Now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
