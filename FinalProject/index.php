<?php
require_once 'config.php';

$pageTitle = 'Home';

include 'includes/header.php';
?>

<section class="hero">
    <h1>Take Control of Your Tasks</h1>

    <p>
        Organize your work, school, and personal projects
        with one simple task tracker.
    </p>

    <div class="hero-buttons">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php" class="button">Go to Dashboard</a>
        <?php else: ?>
            <a href="register.php" class="button">Get Started</a>
            <a href="login.php" class="button button-secondary">Log In</a>
        <?php endif; ?>
    </div>
</section>

<section class="features">
    <h2>Stay Organized</h2>

    <div class="feature-grid">
        <div class="feature-card">
            <h3>Manage Tasks</h3>
            <p>Create, edit, and delete your tasks.</p>
        </div>

        <div class="feature-card">
            <h3>Set Priorities</h3>
            <p>Mark tasks as low, medium, or high priority.</p>
        </div>

        <div class="feature-card">
            <h3>Track Progress</h3>
            <p>Keep track of pending, active, and completed tasks.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
