<?php
header('Content-Type: application/json');
require_once 'connect.php';

if (!isset($_GET['school_label']) || !isset($_GET['program'])) {
    echo json_encode(["error" => "Missing parameter: school_label, program"]);
    exit;
}

$school_label = $_GET['school_label'];
$program = $_GET['program'];

try {
    // 1. Get the category id
    $catStmt = $conn->prepare("SELECT id FROM task_categories WHERE category = :program AND school = :school_label LIMIT 1");
    $catStmt->bindValue(':program', $program, PDO::PARAM_STR);
    $catStmt->bindValue(':school_label', $school_label, PDO::PARAM_STR);
    $catStmt->execute();

    $categoryId = $catStmt->fetchColumn();

    // No matching category, so there are no tasks
    if ($categoryId === false) {
        echo json_encode([]);
        exit;
    }

    // 2. Get the tasks for that category
    $stmt = $conn->prepare("SELECT title FROM component_tasks WHERE id = :category_id AND status = 'Active' ORDER BY title ASC");
    $stmt->bindValue(':category_id', (int) $categoryId, PDO::PARAM_INT);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(["error" => "Could not load tasks"]);
}
?>
