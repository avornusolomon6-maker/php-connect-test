<?php
header('Content-Type: application/json');
require_once 'connect.php'; // make sure this defines $conn as a PDO connection

try {
    $stmt = $conn->prepare("SELECT level FROM levels ORDER BY level ASC");
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result ?: []); // return empty array if no results
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
