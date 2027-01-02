<?php
// acknowledge_notice.php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

$staffName = isset($_POST['staff_name']) ? trim($_POST['staff_name']) : '';
$type = isset($_POST['type']) ? trim($_POST['type']) : '';

// the column name comes from this list, never from the app
$columns = ['notice' => 'notice', 'general' => 'general_notice'];

if ($staffName === '' || !isset($columns[$type])) {
    echo json_encode(["success" => false, "message" => "Missing or invalid parameters"]);
    exit;
}
$column = $columns[$type];

try {
    $stmt = $conn->prepare("UPDATE staffs SET $column = 'read' WHERE LOWER(staff_name) = LOWER(:name)");
    $stmt->bindValue(':name', $staffName, PDO::PARAM_STR);
    $stmt->execute();

    echo json_encode(["success" => true]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Server error when saving"]);
}
