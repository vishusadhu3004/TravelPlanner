<?php
// ============================================================
// Database connection - include this at the top of every page
// require_once __DIR__ . '/includes/config.php';
// ============================================================

$host   = 'localhost';
$dbname = 'travelplanner';
$dbuser = 'root';
$dbpass = '';           // default XAMPP MySQL password is blank

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ------------------------------------------------------------
// Table-existence check.
// If schema.sql wasn't fully imported (or only a small patch script
// was run instead), a page can crash deep in the middle of a request
// with a raw "table doesn't exist" PDOException. Catch that up front
// with a clear, actionable message instead.
// ------------------------------------------------------------
$requiredTables = ['users', 'admin', 'trips', 'hotels', 'transport', 'local_travel', 'tour_packages', 'bookings', 'payments', 'feedback'];
$placeholders = implode(',', array_fill(0, count($requiredTables), '?'));
$stmt = $pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME IN ($placeholders)");
$stmt->execute(array_merge([$dbname], $requiredTables));
$existingTables = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'TABLE_NAME');
$missingTables = array_diff($requiredTables, $existingTables);

if ($missingTables) {
    die(
        "<div style='font-family:sans-serif;max-width:640px;margin:60px auto;padding:26px 30px;border:1px solid #EFC7C0;background:#FBEAE8;border-radius:8px;color:#9A3B2E;'>"
        . "<h2 style='margin-top:0;'>Database setup incomplete</h2>"
        . "<p>The following table(s) are missing from the <code>$dbname</code> database: <strong>" . htmlspecialchars(implode(', ', $missingTables)) . "</strong>.</p>"
        . "<p>To fix this:</p>"
        . "<ul>"
        . "<li>Import <code>database/schema.sql</code> in phpMyAdmin to (re)create everything, <em>or</em></li>"
        . "<li>Run <code>database/repair_missing_tables.sql</code> instead if you just want to add the missing table(s) without touching your existing data.</li>"
        . "</ul>"
        . "</div>"
    );
}

// Start session on every page that includes this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------------
// Self-healing session check.
// If the database was reset/re-imported (e.g. schema.sql re-run)
// while a browser still has an old session cookie, $_SESSION['user_id']
// or $_SESSION['admin_id'] can point at a row that no longer exists.
// That used to surface as a raw foreign-key crash the moment the
// person tried to book something. Instead, quietly clear the stale
// session here so they're just treated as logged out.
// ------------------------------------------------------------
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    if (!$stmt->fetch()) {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['role']);
    }
}
if (isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT admin_id FROM admin WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    if (!$stmt->fetch()) {
        unset($_SESSION['admin_id'], $_SESSION['admin_username']);
    }
}
