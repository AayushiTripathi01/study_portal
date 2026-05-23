<?php
include("config/db.php");
include("layout.php");

$user_id = $_SESSION['user_id'];
$filter_subject = isset($_GET['subject_id']) ? $_GET['subject_id'] : '';
$message = "";

/* --- LOGIC: Add Task --- */
if (isset($_POST['add_task'])) {
    $task_name = mysqli_real_escape_string($conn, $_POST['task_name']);
    $sub_id = $_POST['subject_id'];
    $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : date('Y-m-d');
    
    mysqli_query($conn, "INSERT INTO tasks (user_id, subject_id, task_name, due_date, status) 
                        VALUES ('$user_id', '$sub_id', '$task_name', '$due_date', 'pending')");
    echo "<script>window.location.href='tasks.php" . ($filter_subject ? "?subject_id=$filter_subject" : "") . "';</script>";
}

/* --- LOGIC: File Upload & Auto-Complete --- */
if (isset($_POST['submit_file'])) {
    $task_id = $_POST['task_id'];
    $target_dir = "uploads/assignments/";
    
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    $file_name = time() . "_" . basename($_FILES["assignment_file"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["assignment_file"]["tmp_name"], $target_file)) {
        mysqli_query($conn, "UPDATE tasks SET status='completed', task_file='$file_name' WHERE id='$task_id' AND user_id='$user_id'");
        $message = "Task completed automatically upon file submission!";
    }
}

/* --- LOGIC: Delete Task --- */
if (isset($_GET['delete'])) {
    $task_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tasks WHERE id='$task_id' AND user_id='$user_id'");
    header("Location: tasks.php" . ($filter_subject ? "?subject_id=$filter_subject" : ""));
    exit();
}

$display_title = "All Tasks";
if ($filter_subject) {
    $sub_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT subject_name FROM subjects WHERE id='$filter_subject'"));
    $display_title = ($sub_info['subject_name'] ?? 'Subject') . " Tasks";
}
?>

<style>
    .page-title { font-weight: 800; font-size: 3rem; letter-spacing: -2px; color: #1e293b; }
    
    /* Search Bar Styling */
    .search-container {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 10px 20px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .search-input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        font-weight: 600;
        color: #1e293b !important;
    }

    /* Task Row */
    .task-glass-row {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 25px;
        padding: 18px 25px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }

    .task-glass-row:hover { background: rgba(255, 255, 255, 0.35); transform: translateX(5px); }

    .task-name { font-weight: 700; color: #1e293b; flex: 1; }
    .task-name.done { opacity: 0.6; }

    /* Due Date Heat-Map */
    .due-tag { font-size: 0.75rem; font-weight: 700; padding: 4px 12px; border-radius: 50px; background: rgba(255,255,255,0.3); }
    .due-urgent { color: #ef4444; animation: pulse 2s infinite; font-weight: 900; }
    
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }

    .file-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 700;
        transition: 0.3s;
    }
    
    .file-input-hide { font-size: 0.7rem; max-width: 150px; }

    .delete-action {
        color: rgba(239, 68, 68, 0.4);
        transition: 0.3s;
        padding: 5px 10px;
        font-weight: bold;
        text-decoration: none;
        margin-left: 15px;
    }
    .delete-action:hover { color: #ef4444; }
</style>

<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="page-title"><?php echo $display_title; ?>.</h1>
        </div>
        <div class="search-container" style="width: 300px;">
            <span class="me-2">🔍</span>
            <input type="text" id="taskSearch" class="form-control search-input" placeholder="Search tasks...">
        </div>
    </div>

    <?php if($message) echo "<div class='alert alert-success rounded-pill border-0 fw-bold mb-4 shadow-sm'>$message</div>"; ?>

    <div class="p-4 mb-5" style="background: rgba(255,255,255,0.3); border-radius:30px; border:1px solid rgba(255,255,255,0.4);">
        <form method="POST" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="task_name" class="form-control rounded-pill border-0 px-4 py-2" placeholder="What needs to be done?" required>
            </div>
            <div class="col-md-3">
                <select name="subject_id" class="form-select rounded-pill border-0 px-4 py-2">
                    <?php 
                    $subs = mysqli_query($conn, "SELECT * FROM subjects WHERE user_id='$user_id'");
                    while($s = mysqli_fetch_assoc($subs)) {
                        $sel = ($s['id'] == $filter_subject) ? "selected" : "";
                        echo "<option value='{$s['id']}' $sel>{$s['subject_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="due_date" class="form-control rounded-pill border-0 px-3 py-2">
            </div>
            <div class="col-md-2">
                <button name="add_task" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Add Task</button>
            </div>
        </form>
    </div>

    <div id="taskList">
        <?php 
        $query = "SELECT t.*, s.subject_name FROM tasks t JOIN subjects s ON t.subject_id = s.id WHERE t.user_id='$user_id'";
        if ($filter_subject) { $query .= " AND t.subject_id='$filter_subject'"; }
        $query .= " ORDER BY t.status DESC, t.due_date ASC";
        $tasks_res = mysqli_query($conn, $query);

        while($task = mysqli_fetch_assoc($tasks_res)):
            $is_done = ($task['status'] == 'completed');
            $today = date('Y-m-d');
            $is_urgent = (!$is_done && $task['due_date'] <= $today);
        ?>
            <div class="task-glass-row shadow-sm task-item">
                
                <div class="task-name <?php echo $is_done ? 'done' : ''; ?>">
                    <span class="task-text"><?php echo htmlspecialchars($task['task_name']); ?></span>
                    <div class="d-flex align-items-center gap-3 mt-1">
                        <small class="text-muted fw-bold"><?php echo $task['subject_name']; ?></small>
                        <span class="due-tag <?php echo $is_urgent ? 'due-urgent' : ''; ?>">
                            📅 <?php echo date('M d', strtotime($task['due_date'])); ?>
                        </span>
                    </div>
                </div>

                <div class="actions">
                    <?php if($is_done): ?>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success rounded-pill me-2">✓ Submitted</span>
                            <a href="uploads/assignments/<?php echo $task['task_file']; ?>" target="_blank" class="text-decoration-none small fw-bold text-primary">View File</a>
                        </div>
                    <?php else: ?>
                        <form method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <input type="file" name="assignment_file" class="form-control form-control-sm file-input-hide rounded-pill border-0" required>
                            <button type="submit" name="submit_file" class="file-btn">Finish Task</button>
                        </form>
                    <?php endif; ?>
                </div>

                <a href="?delete=<?php echo $task['id']; ?><?php echo $filter_subject ? '&subject_id='.$filter_subject : ''; ?>" 
                   class="delete-action" onclick="return confirm('Delete this task?')">🗑️</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
document.getElementById('taskSearch').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let items = document.querySelectorAll('.task-item');
    items.forEach(function(item) {
        let text = item.querySelector('.task-text').textContent.toLowerCase();
        item.style.display = text.includes(filter) ? 'flex' : 'none';
    });
});
</script>