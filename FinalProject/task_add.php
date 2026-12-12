<?php
require_once 'auth_check.php';

$pageTitle = 'Add Task';
$errors = array();

$title = '';
$description = '';
$categoryId = '';
$priority = 'medium';
$status = 'pending';
$dueDate = '';

try {
    $categoryStmt = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC');
    $categories = $categoryStmt->fetchAll();
} catch (PDOException $e) {
    error_log('Category loading error: ' . $e->getMessage());
    $categories = array();
    $errors[] = 'Unable to load categories.';
}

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
            $stmt = $pdo->prepare(
                'INSERT INTO tasks
                (user_id, category_id, title, description, priority, status, due_date, created_at, updated_at)
                VALUES
                (:user_id, :category_id, :title, :description, :priority, :status, :due_date, :created_at, :updated_at)'
            );

            $now = date('Y-m-d H:i:s');

            $stmt->execute(array(
                ':user_id' => $_SESSION['user_id'],
                ':category_id' => $categoryId,
                ':title' => $title,
                ':description' => $description,
                ':priority' => $priority,
                ':status' => $status,
                ':due_date' => $dueDate,
                ':created_at' => $now,
                ':updated_at' => $now
            ));

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $e) {
            error_log('Task creation error: ' . $e->getMessage());
            $errors[] = 'Unable to save your task. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<section class="form-card">
    <h1>Add a New Task</h1>
    <p>Enter the details of the task you want to track.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo escape($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="task_add.php">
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

        <button type="submit" class="button">Save Task</button>
        <a href="dashboard.php" class="button button-secondary">Cancel</a>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
