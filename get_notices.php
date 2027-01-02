<?php
// get_notices.php
error_reporting(0);
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
//ini_set('display_errors', '0');
//ini_set('log_errors', '1');
header('Content-Type: application/json');
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

$staffName = isset($_POST['staff_name']) ? trim($_POST['staff_name']) : '';
if ($staffName === '') {
    echo json_encode(["success" => false, "message" => "Missing required parameters"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT notice, general_notice FROM staffs WHERE LOWER(staff_name) = LOWER(:name) LIMIT 1");
    $stmt->bindValue(':name', $staffName, PDO::PARAM_STR);
    $stmt->execute();
    $staffRow = $stmt->fetch(PDO::FETCH_ASSOC);

    $notices = [];

    if ($staffRow) {
        // 1) personal notice
        $personal = trim((string)($staffRow['notice'] ?? ''));
        if ($personal !== '' && strtolower($personal) !== 'read') {
            $notices[] = ["type" => "notice", "subject" => "NOTICE", "message" => $personal];
        }

        // 2) general notice (only fetched when the staff flag is not "read")
        $flag = trim((string)($staffRow['general_notice'] ?? ''));
        if ($flag !== '' && strtolower($flag) !== 'read') {
            $generalStmt = $conn->query("SELECT subject, notice FROM general_notice LIMIT 1");
            $generalRow = $generalStmt->fetch(PDO::FETCH_ASSOC);
            if ($generalRow && trim((string)($generalRow['notice'] ?? '')) !== '') {
                $subject = trim((string)($generalRow['subject'] ?? ''));
                $notices[] = [
                    "type"    => "general",
                    "subject" => $subject !== '' ? $subject : "NOTICE",
                    "message" => $generalRow['notice']
                ];
            }
        }
    }

    echo json_encode(["success" => true, "notices" => $notices]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Server error when loading notices"]);
}
