<?php
require_once 'config.php';

$pageTitle = 'Create Account';
$errors = array();

$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(filter_input(INPUT_POST, 'username', FILTER_UNSAFE_RAW));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW));
    $password = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);
    $confirmPassword = filter_input(INPUT_POST, 'confirm_password', FILTER_UNSAFE_RAW);

    if ($username === '' || $username === false) {
        $errors[] = 'Username is required.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3-50 characters and contain only letters, numbers, and underscores.';
    }

    if ($email === '' || $email === false || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($password === false || strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        try {
            $check = $pdo->prepare(
                'SELECT id FROM users WHERE username = :username OR email = :email'
            );

            $check->execute(array(
                ':username' => $username,
                ':email' => $email
            ));

            if ($check->fetch()) {
                $errors[] = 'That username or email is already registered.';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insert = $pdo->prepare(
                    'INSERT INTO users (username, email, password_hash, created_at)
                     VALUES (:username, :email, :password_hash, :created_at)'
                );

                $insert->execute(array(
                    ':username' => $username,
                    ':email' => $email,
                    ':password_hash' => $passwordHash,
                    ':created_at' => date('Y-m-d H:i:s')
                ));

                session_regenerate_id(true);
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;

                header('Location: dashboard.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log('Registration error: ' . $e->getMessage());
            $errors[] = 'Registration could not be completed. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h1>Create Your Account</h1>
    <p>Register to start organizing your tasks.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo escape($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
               maxlength="50" required
               value="<?php echo escape($username); ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               maxlength="150" required
               value="<?php echo escape($email); ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               minlength="8" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password"
               name="confirm_password" required>

        <button type="submit" class="button">Create Account</button>
    </form>

    <p class="form-link">
        Already registered? <a href="login.php">Log in here</a>.
    </p>
</section>

<?php include 'includes/footer.php'; ?>
