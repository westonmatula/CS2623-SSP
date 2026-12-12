
<?php
require_once 'auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: dashboard.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'DELETE FROM tasks WHERE id = :id AND user_id = :user_id'
    );

    $stmt->execute(array(
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ));

    header('Location: dashboard.php');
    exit;

} catch (PDOException $e) {
    error_log('Task deletion error: ' . $e->getMessage());
    die('Unable to delete this task. Please try again.');
}
?>
