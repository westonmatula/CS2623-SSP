<?php
require_once 'config.php';

$pageTitle = 'Log In';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW));
    $password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

    if ($email === '' || $email === false ||
        $password === false || $password === '') {
        $error = 'Enter your email and password.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'SELECT id, username, password_hash
                 FROM users
                 WHERE email = :email
                 LIMIT 1'
            );

            $stmt->execute(array(':email' => $email));
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Incorrect email or password.';
            }
        } catch (PDOException $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'Unable to log in right now. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h1>Welcome Back</h1>
    <p>Log in to manage your tasks.</p>

    <?php if ($error !== ''): ?>
        <div class="alert error">
            <p><?php echo escape($error); ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               required value="<?php echo escape($email); ?>">

        <label for="password">Password</label>
        <input type="password" id="password"
               name="password" required>

        <button type="submit" class="button">Log In</button>
    </form>

    <p class="form-link">
        Don't have an account? <a href="register.php">Register here</a>.
    </p>
</section>

<?php include 'includes/footer.php'; ?>
