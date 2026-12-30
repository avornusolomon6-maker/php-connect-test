<?php
header('Content-Type: application/json');
require_once 'connect.php';   

$module = trim($_POST['table'] ?? '');

$allowedModules = ['results', 'sandwich_results']; // actual module/table names

if (!in_array($module, $allowedModules, true)) {
    echo json_encode(['success' => false, 'message' => 'Unknown module']);
    exit;
}

try {
    $stmt = $pdo->query('SELECT std_id, std_program, std_level FROM "' . $module . '" ORDER BY CAST(NULLIF(regexp_replace(std_id, '[^0-9]', '', 'g'), '') AS BIGINT) ASC NULLS LAST, std_id ASC');
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Could not load students']);
}
