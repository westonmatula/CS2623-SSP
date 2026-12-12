<?php
require_once 'auth_check.php';

$pageTitle = 'Dashboard';

$status = filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW);
$priority = filter_input(INPUT_GET, 'priority', FILTER_UNSAFE_RAW);
$search = filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW);

if ($status === false || $status === null) {
    $status = '';
}

if ($priority === false || $priority === null) {
    $priority = '';
}

if ($search === false || $search === null) {
    $search = '';
}

$allowedStatuses = array('pending', 'in_progress', 'done');
$allowedPriorities = array('low', 'medium', 'high');

try {
    $sql = 'SELECT tasks.*, categories.name AS category_name
            FROM tasks
            LEFT JOIN categories ON tasks.category_id = categories.id
            WHERE tasks.user_id = :user_id';

    $params = array(':user_id' => $_SESSION['user_id']);

    if (in_array($status, $allowedStatuses, true)) {
        $sql .= ' AND tasks.status = :status';
        $params[':status'] = $status;
    }

    if (in_array($priority, $allowedPriorities, true)) {
        $sql .= ' AND tasks.priority = :priority';
        $params[':priority'] = $priority;
    }

    if ($search !== '') {
        $sql .= ' AND tasks.title LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    $sql .= ' ORDER BY
              CASE WHEN tasks.due_date IS NULL THEN 1 ELSE 0 END,
              tasks.due_date ASC,
              tasks.created_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tasks = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log('Dashboard error: ' . $e->getMessage());
    $tasks = array();
    $pageError = 'Unable to load your tasks right now.';
}

include 'includes/header.php';
?>

<div class="dashboard-heading">
    <div>
        <h1>My Dashboard</h1>
        <p>Welcome, <?php echo escape($_SESSION['username']); ?>!</p>
    </div>

    <a href="task_add.php" class="button">+ Add Task</a>
</div>

<?php if (isset($pageError)): ?>
    <div class="alert error">
        <?php echo escape($pageError); ?>
    </div>
<?php endif; ?>

<section class="filter-card">
    <h2>Find Tasks</h2>

    <form method="get" action="dashboard.php" class="filter-form">
        <div>
            <label for="search">Search by title</label>
            <input type="text" id="search" name="search"
                   value="<?php echo escape($search); ?>">
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                <option value="pending" <?php if ($status === 'pending') echo 'selected'; ?>>Pending</option>
                <option value="in_progress" <?php if ($status === 'in_progress') echo 'selected'; ?>>In Progress</option>
                <option value="done" <?php if ($status === 'done') echo 'selected'; ?>>Done</option>
            </select>
        </div>

        <div>
            <label for="priority">Priority</label>
            <select id="priority" name="priority">
                <option value="">All priorities</option>
                <option value="low" <?php if ($priority === 'low') echo 'selected'; ?>>Low</option>
                <option value="medium" <?php if ($priority === 'medium') echo 'selected'; ?>>Medium</option>
                <option value="high" <?php if ($priority === 'high') echo 'selected'; ?>>High</option>
            </select>
        </div>

        <button type="submit" class="button">Filter</button>
        <a href="dashboard.php" class="button button-secondary">Clear</a>
    </form>
</section>

<section class="task-section">
    <h2>Your Tasks (<?php echo count($tasks); ?>)</h2>

    <?php if (empty($tasks)): ?>
        <div class="empty-state">
            <p>You don't have any tasks matching these filters.</p>
            <a href="task_add.php">Create your first task</a>
        </div>
    <?php else: ?>

        <div class="task-list">
            <?php foreach ($tasks as $task): ?>
                <?php
                $isOverdue = (
                    !empty($task['due_date']) &&
                    $task['due_date'] < date('Y-m-d') &&
                    $task['status'] !== 'done'
                );
                ?>

                <article class="task-card <?php echo $isOverdue ? 'overdue' : ''; ?>">
                    <div class="task-top">
                        <h3><?php echo escape($task['title']); ?></h3>

                        <span class="priority priority-<?php echo escape($task['priority']); ?>">
                            <?php echo escape(ucfirst($task['priority'])); ?> Priority
                        </span>
                    </div>

                    <p><?php echo nl2br(escape($task['description'])); ?></p>

                    <div class="task-details">
                        <span>Category: <?php echo escape($task['category_name'] ? $task['category_name'] : 'Uncategorized'); ?></span>

                        <span>Status: <?php echo escape(str_replace('_', ' ', ucfirst($task['status']))); ?></span>

                        <span>
                            Due:
                            <?php echo $task['due_date'] ? escape($task['due_date']) : 'No due date'; ?>
                        </span>
                    </div>

                    <?php if ($isOverdue): ?>
                        <p class="overdue-label">Overdue</p>
                    <?php endif; ?>

                    <div class="task-actions">
                        <a href="task_edit.php?id=<?php echo (int)$task['id']; ?>" class="button button-small">Edit</a>

                        <form method="post" action="task_delete.php"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                            <input type="hidden" name="id"
                                   value="<?php echo (int)$task['id']; ?>">
                            <button type="submit" class="button button-danger button-small">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
