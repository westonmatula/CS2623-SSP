<?php
// Read input safely
$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
$email    = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
$phone    = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS);
$zip      = filter_input(INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS);
$url      = filter_input(INPUT_POST, "url", FILTER_SANITIZE_URL);

$username = $username === false || $username === null ? "" : $username;
$email    = $email === false || $email === null ? "" : $email;
$phone    = $phone === false || $phone === null ? "" : $phone;
$zip      = $zip === false || $zip === null ? "" : $zip;
$url      = $url === false || $url === null ? "" : $url;

// Validation errors
$errors = [];

// Only validate after form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Username: 3-20 letters and digits
    if (strlen($username) > 20 ||
        !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
        $errors["username"] = "Username must contain 3-20 letters and digits.";
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    // US phone number
    if (strlen($phone) > 20 ||
        !preg_match('/^(?:\(\d{3}\)|\d{3})[-.\s]?\d{3}[-.\s]?\d{4}$/', $phone)) {
        $errors["phone"] = "Enter a valid US phone number.";
    }

    // ZIP code: 12345 or 12345-6789
    if (strlen($zip) > 10 ||
        !preg_match('/^\d{5}(-\d{4})?$/', $zip)) {
        $errors["zip"] = "Enter a valid 5-digit or ZIP+4 ZIP code.";
    }

    // URL validation
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $errors["url"] = "Enter a valid URL including https://.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 19-01 - Regular Expressions</title>

    <style>
        body {
            font-family: Calibri, sans-serif;
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
        }

        h1 {
            color: #000000;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 9px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #000000;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: #B00020;
        }

        .success {
            color: #006B3C;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #ffffff;
            color: white;
        }
    </style>
</head>

<body>

<h1>Exercise 19-01: Regular Expressions</h1>

<p>Enter your information below for validation.</p>

<form method="POST" action="">

    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Email Address:</label>
    <input type="email" name="email" required>

    <label>Phone Number:</label>
    <input type="text" name="phone" required>

    <label>ZIP Code:</label>
    <input type="text" name="zip" required>

    <label>Website URL:</label>
    <input type="text" name="url" required>

    <button type="submit">Validate Information</button>

</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

    <?php if (!empty($errors)): ?>

        <h2 class="error">Validation Errors</h2>

        <?php foreach ($errors as $msg): ?>
            <p class="error">
                <?php echo htmlspecialchars($msg, ENT_QUOTES, "UTF-8"); ?>
            </p>
        <?php endforeach; ?>

    <?php else: ?>

        <h2 class="success">Validation Successful!</h2>

        <table>
            <tr>
                <th>Field</th>
                <th>Validated Value</th>
            </tr>

            <tr>
                <td>Username</td>
                <td><?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td><?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?></td>
            </tr>

            <tr>
                <td>Phone</td>
                <td><?php echo htmlspecialchars($phone, ENT_QUOTES, "UTF-8"); ?></td>
            </tr>

            <tr>
                <td>ZIP Code</td>
                <td><?php echo htmlspecialchars($zip, ENT_QUOTES, "UTF-8"); ?></td>
            </tr>

            <tr>
                <td>URL</td>
                <td><?php echo htmlspecialchars($url, ENT_QUOTES, "UTF-8"); ?></td>
            </tr>
        </table>

    <?php endif; ?>

<?php endif; ?>

</body>
</html>
