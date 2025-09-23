<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "task_manager";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Handle sorting
$order_by = "due_date ASC"; // default
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'priority') { $order_by = "FIELD(priority,'High','Medium','Low')"; }
    elseif ($_GET['sort'] == 'date') { $order_by = "due_date ASC"; }
}

// Fetch tasks
$sql = "SELECT * FROM tasks ORDER BY $order_by";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Task Manager</title>
<style>
/* === Body & Container === */
body {
    background: linear-gradient(135deg, #f0f7f9, #fdf6fb);
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    padding: 50px 0;
    min-height: 100vh;
}

.container {
    background: #fff;
    padding: 35px 40px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    width: 480px;
}

/* === Header === */
h1 {
    text-align: center;
    color: #6a1b9a;
    font-weight: 700;
    margin-bottom: 15px;
}

/* === Sort Buttons === */
.sort-options {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
}

.sort-options a {
    padding: 8px 16px;
    background: linear-gradient(45deg,#ff80ab,#b388ff);
    color: #fff;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 500;
    transition: all 0.3s;
}

.sort-options a:hover {
    background: linear-gradient(45deg,#b388ff,#ff80ab);
    transform: translateY(-2px);
}

/* === Form === */
.task-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
}

.task-form input, .task-form select {
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #dcdcdc;
    font-size: 0.95rem;
}

.task-form button {
    padding: 12px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(45deg,#ff80ab,#b388ff);
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
}

.task-form button:hover { transform: translateY(-2px); }

/* === Task List === */
.task-list { list-style: none; }

.task-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 18px;
    margin-bottom: 14px;
    background: #f3e5f5;
    border-radius: 15px;
    transition: 0.2s;
}

.task-list li.done { opacity: 0.6; text-decoration: line-through; background:#dcedc8; }

.task-info { display: flex; flex-direction: column; }

.task-title { font-weight: 600; color: #4a148c; }
.task-meta { font-size:0.85rem;color:#6a1b9a;margin-top:3px; }

/* Repeat & Priority Badges */
.badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 8px;
    font-size: 0.75rem;
    color:#fff;
    margin-left:6px;
    font-weight:500;
}

.repeat-none{background:#9e9e9e;}
.repeat-daily{background:#ff8a65;}
.repeat-weekly{background:#4db6ac;}
.repeat-monthly{background:#9575cd;}

.priority-High{background:#e53935;}
.priority-Medium{background:#fb8c00;}
.priority-Low{background:#43a047;}

/* Action Buttons */
.task-actions { display:flex; gap:8px; align-items:center; }
.edit-btn{color:#2196F3; cursor:pointer;}
.delete-btn{color:#f44336; cursor:pointer;}
.checkbox { width:18px; height:18px; cursor:pointer; }
</style>
</head>
<body>
<div class="container">
<h1>📋 Smart Task Manager</h1>

<!-- Sort Options -->
<div class="sort-options">
<a href="?sort=priority">Sort by Priority</a>
<a href="?sort=date">Sort by Due Date</a>
</div>

<!-- Add Task Form -->
<form action="add_task.php" method="POST" class="task-form">
<input type="text" name="title" placeholder="Enter task" required>
<input type="date" name="due_date" required>
<select name="repeat_interval">
<option value="none">No Repeat</option>
<option value="daily">Daily</option>
<option value="weekly">Weekly</option>
<option value="monthly">Monthly</option>
</select>
<select name="priority">
<option value="Low">Low</option>
<option value="Medium" selected>Medium</option>
<option value="High">High</option>
</select>
<button type="submit">Add Task</button>
</form>

<!-- Task List -->
<ul class="task-list">
<?php if ($result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>
<?php
$repeat_class = "repeat-".strtolower($row['repeat_interval']);
$priority_class = "priority-".$row['priority'];
$done_class = $row['completed'] ? "done" : "";
?>
<li class="<?= $done_class; ?>" data-id="<?= $row['id']; ?>" data-title="<?= htmlspecialchars($row['title']); ?>" data-due="<?= $row['due_date']; ?>" data-repeat="<?= $row['repeat_interval']; ?>" data-priority="<?= $row['priority']; ?>" >
<input type="checkbox" class="checkbox" <?= $row['completed']?'checked':''; ?> >
<div class="task-info">
<span class="task-title"><?= htmlspecialchars($row['title']); ?></span>
<span class="task-meta">
Due: <?= $row['due_date']; ?>
<span class="badge <?= $repeat_class; ?>"><?= ucfirst($row['repeat_interval']); ?></span>
<span class="badge <?= $priority_class; ?>"><?= $row['priority']; ?></span>
</span>
</div>
<div class="task-actions">
<span class="edit-btn">✏️</span>
<a href="delete_task.php?id=<?= $row['id']; ?>" class="delete-btn">❌</a>
</div>
</li>
<?php endwhile; ?>
<?php else: ?>
<li class="no-tasks">No tasks yet!</li>
<?php endif; ?>
</ul>
</div>

<!-- Include modal JS and AJAX for checkbox and edit modal (like previous version) -->
<script>
// Checklist toggle
document.querySelectorAll('.checkbox').forEach(ch => {
ch.addEventListener('change', function(){
    const li = this.closest('li');
    const id = li.dataset.id;
    const completed = this.checked ? 1 : 0;
    fetch('update_task.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`id=${id}&completed=${completed}`
    }).then(()=>{ li.classList.toggle('done',completed); });
});
});
</script>
</body>
</html>




