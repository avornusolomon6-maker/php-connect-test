<?php
// get_students.php
error_reporting(0);                // keep the response valid JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'connect.php';             // gives $conn for the school in X-School-Code

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

$module = isset($_POST['table']) ? trim($_POST['table']) : '';

// same list as fetch_results.php
$allowedModules = ['results', 'sandwich_results'];
if (!in_array($module, $allowedModules, true)) {
    echo json_encode(["success" => false, "message" => "Invalid module"]);
    exit;
}

try {
    $sql = "SELECT DISTINCT std_id, std_program, std_level
            FROM $module
            WHERE std_id IS NOT NULL AND std_id <> ''
            ORDER BY std_id";
    $stmt = $conn->query($sql);

    $rows = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $rows[] = [
            "std_id"      => $row['std_id'] ?? "",
            "std_program" => $row['std_program'] ?? "",
            "std_level"   => $row['std_level'] ?? ""
        ];
    }

    echo json_encode(["success" => true, "data" => $rows]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Server error when loading students"]);
}
