<?php
// Returns a school's public details. Used by the app before login.
require __DIR__ . '/connect.php';

// Only these fields leave the server (never database names or secrets)
$fields = [
    'school_code', 'full_name', 'primary_color', 'logo_url', 'school_motto',
    'school_address', 'school_phone', 'school_email', 'school_website',
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = $school[$field] ?? '';
}

header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'school' => $data]);
