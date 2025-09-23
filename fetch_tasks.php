<?php
include 'db.php';

$result = $conn->query("SELECT * FROM tasks ORDER BY due_date ASC");

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);

$conn->close();
?>
