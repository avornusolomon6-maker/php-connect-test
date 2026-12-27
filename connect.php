<?php
// Multi-school connection. Include this file as before: it gives you $conn,
// connected to the database of the school named in the request, plus $school.
// No passwords here: everything comes from Render environment variables.

// Must match the table name in your registry database
const REGISTRY_TABLE = 'clients';
// The school code is also the name of that school's database

function fail(int $status, string $message): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'status' => 'error', 'message' => $message]);
    exit;
}

function env(string $name): string {
    $value = getenv($name);
    if ($value === false || $value === '') {
        error_log("Missing environment variable: $name");
        fail(500, 'Server configuration error');
    }
    return trim($value, " \t\n\r\"'");
}

// Accepts the JDBC style URL the desktop app uses
function openDb(string $jdbcUrl, string $user, string $pass, ?string $dbName = null): PDO {
    $p = parse_url(preg_replace('/^jdbc:/', '', $jdbcUrl));
    if (empty($p['host'])) {
        error_log('Invalid database URL');
        fail(500, 'Server configuration error');
    }
    $db = $dbName ?? ltrim($p['path'] ?? '', '/');
    $port = $p['port'] ?? 5432;
    $dsn = "pgsql:host={$p['host']};port=$port;dbname=$db;sslmode=require";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
    ]);
    // Same purpose as prepareThreshold=0: safe with Neon's pooler
    $pdo->setAttribute(PDO::PGSQL_ATTR_DISABLE_PREPARES, true);
    return $pdo;
}

function requestSchoolCode(): string {
    $code = $_SERVER['HTTP_X_SCHOOL_CODE'] ?? $_POST['school_code'] ?? $_GET['school_code'] ?? null;
    if ($code === null) {
        $body = json_decode(file_get_contents('php://input'), true);
        $code = is_array($body) ? ($body['school_code'] ?? null) : null;
    }
    $code = is_string($code) ? strtolower(trim($code)) : '';
    if (!preg_match('/^[a-z0-9_-]{2,63}$/', $code)) {
        fail(400, 'A valid school code is required');
    }
    return $code;
}

try {
    $registry = openDb(env('REGISTRY_DB_URL'), env('REGISTRY_DB_USER'), env('REGISTRY_DB_PASS'));
    $code = requestSchoolCode();
    $stmt = $registry->prepare(
        'SELECT school_code, full_name, primary_color, logo_url, school_motto,
                school_address, school_phone, school_email, school_website
         FROM ' . REGISTRY_TABLE . ' WHERE school_code = ? LIMIT 1'
    );
    $stmt->execute([$code]);
    $school = $stmt->fetch(PDO::FETCH_ASSOC);
    $registry = null;

    if (!$school) {
        fail(404, 'School code not found');
    }

    // $code is validated above and exists in the registry
    $conn = openDb(env('DB_BASE_URL'), env('DB_USER'), env('DB_PASS'), $code);
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    fail(503, 'Database connection failed');
}
