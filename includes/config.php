<?php

// Database Configuration

define('DB_HOST', 'localhost');

define('DB_USER', 'binbuddies');

define('DB_PASS', 'Mike5515!!!!');

define('DB_NAME', 'binbuddies');

// Site Configuration

define('SITE_NAME', 'Bin Buddies');

define('SITE_URL', 'https://yourdomain.com');

define('ADMIN_EMAIL', 'info@binbuddies.com');

// Pricing

define('STANDARD_PRICE', 25);

define('PREMIUM_PRICE', 50);

// Service Area

define('SERVICE_AREA', 'Henry County & Surrounding Areas');

// Database Connection

function getDBConnection() {

    try {

        $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;

    } catch(PDOException $e) {

        error_log("Connection failed: " . $e->getMessage());

        return null;

    }

}

?>