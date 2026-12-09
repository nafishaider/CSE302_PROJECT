<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'advising_management_db';
try {
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed. Check config.php and import database.sql.');
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function require_login(): void {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function require_role(string $role): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) { http_response_code(403); exit('Access denied.'); }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(400); exit('Invalid request token. Please go back and retry.');
        }
    }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.h($f['type']).'">'.h($f['message']).'</div>';
    }
}
function page_header(string $title): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title><link rel="stylesheet" href="style.css"></head><body><header class="topbar"><a class="brand" href="index.php">EWU Advising</a><nav>';
    if (!empty($_SESSION['user_id'])) {
        if ($_SESSION['role']==='admin') echo '<a href="admin_dashboard.php">Admin</a>';
        else echo '<a href="student_dashboard.php">Dashboard</a><a href="offered_courses.php">Offered Courses</a><a href="my_courses.php">My Courses</a>';
        echo '<span class="nav-user">'.h($_SESSION['full_name']).'</span><a href="logout.php">Logout</a>';
    } else echo '<a href="login.php">Login</a>';
    echo '</nav></header><main class="container">';
    show_flash();
}
function page_footer(): void { echo '</main><footer> CSE302 Database Systems · Advising Management System</footer></body></html>'; }
