<?php
header('Content-Type: application/json');
require_once 'connect.php';

try {
    $sql = "SELECT * FROM settings";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode([
            "success" => false,
            "message" => "Data not found, please contact your administrator"
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "module" => $row['module'],
        "edit_program"  => $row['program_change'],
        "academic_year" => $row['academic_year'],
        "semester" => $row['semester'],
        "std_id_prefix" => $row['std_id_prefix'],
        "std_id_minimum" => $row['std_id_minimum'],
        "std_id_maximum" => $row['std_id_maximum'],
        "type_std_id" => $row['type_std_id']
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
