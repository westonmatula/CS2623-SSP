<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Task Tracker';
}

if (!function_exists('escape')) {
    function escape($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($pageTitle); ?> | Personal Task Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="index.php">Task Tracker</a>

        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="task_add.php">Add Task</a>
                <a href="logout.php">Log Out</a>
            <?php else: ?>
                <a href="index.php">Home</a>
                <a href="login.php">Log In</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">
