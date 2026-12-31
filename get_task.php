<?php
header('Content-Type: application/json');
require 'connect.php';

$title = $_GET['title'] ?? '';
$tasktype = $_GET['tasktype'] ?? '';
$school_label = $_GET['school_label'] ?? '';

if (empty($title)) {
    echo json_encode(["success" => false, "message" => "No title provided"]);
    exit;
}
if (empty($tasktype)) {
    echo json_encode(["success" => false, "message" => "No task type provided"]);
    exit;
}
if (empty($school_label)) {
    echo json_encode(["success" => false, "message" => "No school provided"]);
    exit;
}

try {
    // Step 1: Get the category id
    $catStmt = $conn->prepare("SELECT id FROM task_categories WHERE LOWER(category) = LOWER(?) AND LOWER(school) = LOWER(?) LIMIT 1");
    $catStmt->execute([$tasktype, $school_label]);
    $categoryId = $catStmt->fetchColumn();

    if ($categoryId === false) {
        echo json_encode(["success" => false, "message" => "Task type not found"]);
        exit;
    }

    // Step 2: Get component_task_id
    $stmt = $conn->prepare("SELECT component_task_id FROM component_tasks WHERE LOWER(title) = LOWER(?) AND id = ?");
    $stmt->execute([$title, (int) $categoryId]);
    $componentTaskId = $stmt->fetchColumn();

    if ($componentTaskId === false) {
        echo json_encode(["success" => false, "message" => "Task not found"]);
        exit;
    }

    // Step 3: Get all task names for that component
    $stmt2 = $conn->prepare("SELECT task_name FROM tasks WHERE component_task_id = ? AND status = 'Active' ORDER BY task_id ASC");
    $stmt2->execute([$componentTaskId]);

    echo json_encode([
        "success" => true,
        "tasks" => $stmt2->fetchAll(PDO::FETCH_COLUMN)
    ]);
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(["success" => false, "message" => "Database error"]);
}
?>
