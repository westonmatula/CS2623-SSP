<?php
// Custom Exception Class
class DatabaseException extends RuntimeException
{
    public function __construct($message, $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

// Initialize variables
$pdo = null;
$rows = [];
$databaseError = false;
$fileError = false;
$handle = false;
$data = "";

// PDO Database Connection
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=testdb;charset=utf8mb4",
        "dbuser",
        "dbpassword"
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    try {
        throw new DatabaseException(
            "Database unavailable",
            503,
            $e
        );
    } catch (DatabaseException $dbError) {
        error_log("DatabaseException: " . $dbError->getMessage());
        $databaseError = true;
    }
}

// Database Query
$stmt = null;

try {

    if ($pdo === null) {
        throw new RuntimeException("Database connection unavailable.");
    }

    $result = $pdo->query("SELECT 1");

    $count = $result ? $result->fetchColumn() : 0;
    if ($count === false) {
        $count = 0;
    }

    $rows[] = ["id" => 1, "name" => "Database Connection Test"];

} catch (Exception $e) {

    error_log("Database query error: " . $e->getMessage());
    $databaseError = true;

} finally {

    $stmt = null;
}

// File Reading with Exception Handling
try {

    $handle = fopen(__FILE__, "r");

    if ($handle === false) {
        throw new RuntimeException("Unable to open file.");
    }

    $data = fread($handle, 4096);

    if ($data === false) {
        throw new RuntimeException("Unable to read file.");
    }

} catch (Exception $e) {

    error_log("File resource error: " . $e->getMessage());
    $fileError = true;

} finally {

    if (is_resource($handle)) {
        fclose($handle);
    }
}

// Apollo Timezone
$now = new DateTime(
    "now",
    new DateTimeZone("America/Chicago")
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exercise 20-01 - Error Handling</title>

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

        h2 {
            color: #006B7D;
        }

        .success {
            color: #006B3C;
        }

        .error {
            color: #B00020;
        }

        .section {
            background-color: white;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #006B7D;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #1B2A6B;
            color: white;
        }
    </style>
</head>

<body>

<h1>Exercise 20-01: Error Handling & Exceptions</h1>

<p>PHP Error Handling </p>

<div class="section">
    <h2>Database Connection</h2>

    <?php if ($databaseError): ?>

        <p class="error">
            A database error occurred. Please try again.
        </p>

    <?php else: ?>

        <p class="success">
            Database connection successful.
        </p>

    <?php endif; ?>
</div>

<div class="section">
    <h2>Database Query</h2>

    <?php if ($databaseError): ?>

        <p class="error">
            A database error occurred. Please try again.
        </p>

    <?php else: ?>

        <p class="success">
            Database query completed successfully.
        </p>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>

            <?php foreach ($rows as $row): ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars(
                            (string)$row["id"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars(
                            (string)$row["name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>
</div>

<div class="section">
    <h2>File Reading</h2>

    <?php if ($fileError): ?>

        <p class="error">
            The requested resource is temporarily unavailable.
        </p>

    <?php else: ?>

        <p class="success">
            File opened and read successfully.
        </p>

    <?php endif; ?>
</div>

<div class="section">
    <h2>PHP 5.6 Compatible Features Demonstrated</h2>

    <ul>
        <li>Custom DatabaseException class</li>
        <li>PDOException try/catch handling</li>
        <li>Exception catch handling</li>
        <li>Finally blocks for cleanup</li>
        <li>Null checks for PDO and query results</li>
        <li>error_log() for error reporting</li>
    </ul>
</div>

<div class="section">
    <h2>Server Date and Time</h2>

    <p>
        <?php echo htmlspecialchars(
            $now->format("Y-m-d H:i:s T"),
            ENT_QUOTES,
            "UTF-8"
        ); ?>
    </p>
</div>

</body>
</html>
