<?php
require_once 'auth_check.php';

$pageTitle = 'Edit Task';
$errors = array();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: dashboard.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT * FROM tasks WHERE id = :id AND user_id = :user_id'
    );

    $stmt->execute(array(
        ':id' => $id,
        ':user_id' => $_SESSION['user_id']
    ));

    $task = $stmt->fetch();

    if (!$task) {
        header('Location: dashboard.php');
        exit;
    }

    $categoryStmt = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
    $categories = $categoryStmt->fetchAll();

} catch (PDOException $e) {
    error_log('Task loading error: ' . $e->getMessage());
    die('Unable to load this task.');
}

$title = $task['title'];
$description = $task['description'];
$categoryId = $task['category_id'];
$priority = $task['priority'];
$status = $task['status'];
$dueDate = $task['due_date'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim(filter_input(INPUT_POST, 'title', FILTER_UNSAFE_RAW));
    $description = trim(filter_input(INPUT_POST, 'description', FILTER_UNSAFE_RAW));
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $priority = filter_input(INPUT_POST, 'priority', FILTER_UNSAFE_RAW);
    $status = filter_input(INPUT_POST, 'status', FILTER_UNSAFE_RAW);
    $dueDate = filter_input(INPUT_POST, 'due_date', FILTER_UNSAFE_RAW);

    if ($title === '' || $title === false || strlen($title) > 200) {
        $errors[] = 'Title is required and must be no more than 200 characters.';
    }

    if (!in_array($priority, array('low', 'medium', 'high'), true)) {
        $errors[] = 'Select a valid priority.';
    }

    if (!in_array($status, array('pending', 'in_progress', 'done'), true)) {
        $errors[] = 'Select a valid status.';
    }

    if ($categoryId === false || $categoryId === null) {
        $categoryId = null;
    }

    if ($dueDate === false || $dueDate === '') {
        $dueDate = null;
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)) {
        $errors[] = 'Enter a valid due date.';
    }

    if (empty($errors)) {
        try {
            $update = $pdo->prepare(
                'UPDATE tasks
                 SET category_id = :category_id,
                     title = :title,
                     description = :description,
                     priority = :priority,
                     status = :status,
                     due_date = :due_date,
                     updated_at = :updated_at
                 WHERE id = :id AND user_id = :user_id'
            );

            $update->execute(array(
                ':category_id' => $categoryId,
                ':title' => $title,
                ':description' => $description,
                ':priority' => $priority,
                ':status' => $status,
                ':due_date' => $dueDate,
                ':updated_at' => date('Y-m-d H:i:s'),
                ':id' => $id,
                ':user_id' => $_SESSION['user_id']
            ));

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $e) {
            error_log('Task update error: ' . $e->getMessage());
            $errors[] = 'Unable to update this task.';
        }
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h1>Edit Task</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo escape($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="task_edit.php?id=<?php echo (int)$id; ?>">
        <label for="title">Task Title</label>
        <input type="text" id="title" name="title"
               maxlength="200" required
               value="<?php echo escape($title); ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5"><?php echo escape($description); ?></textarea>

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">Uncategorized</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo (int)$category['id']; ?>"
                    <?php if ($categoryId == $category['id']) echo 'selected'; ?>>
                    <?php echo escape($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <option value="low" <?php if ($priority === 'low') echo 'selected'; ?>>Low</option>
            <option value="medium" <?php if ($priority === 'medium') echo 'selected'; ?>>Medium</option>
            <option value="high" <?php if ($priority === 'high') echo 'selected'; ?>>High</option>
        </select>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pending" <?php if ($status === 'pending') echo 'selected'; ?>>Pending</option>
            <option value="in_progress" <?php if ($status === 'in_progress') echo 'selected'; ?>>In Progress</option>
            <option value="done" <?php if ($status === 'done') echo 'selected'; ?>>Done</option>
        </select>

        <label for="due_date">Due Date</label>
        <input type="date" id="due_date" name="due_date"
               value="<?php echo escape($dueDate); ?>">

        <button type="submit" class="button">Update Task</button>
        <a href="dashboard.php" class="button button-secondary">Cancel</a>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
