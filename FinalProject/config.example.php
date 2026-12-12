<?php
// Set the application timezone.
date_default_timezone_set('America/Chicago');

// Determine whether the application is running on Apollo.
$isApollo = (
    isset($_SERVER['HTTP_HOST']) &&
    strpos($_SERVER['HTTP_HOST'], 'apollo.occc.edu') !== false
);

// Database settings.
if ($isApollo) {
    $host = 'localhost';
    $dbname = 'user3307_db';
    $username = 'user3307';
    $password = 'your_database_password_here';
} else {
    // Local XAMPP settings.
    $host = 'localhost';
    $dbname = 'cs2623_final';
    $username = 'root';
    $password = '';
}

// Connect to the database.
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    die('A database connection error occurred. Please try again later.');
}

// Start the session if one is not already active.
if (session_id() === '') {
    session_start();
}
?>
