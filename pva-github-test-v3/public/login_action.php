<?php
// public/login_action.php – server endpoint za AJAX login
if (session_status()===PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require __DIR__.'/includes/db.php';

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass  = $_POST['pass'] ?? '';

if ($email === '' || $pass === '') {
    echo json_encode(['ok'=>false,'error'=>'Sva polja moraju biti uneta.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Normalizacija email-a (lowercase + trim)
$email_norm = strtolower($email);
$email_norm = mysqli_real_escape_string($kon, $email_norm);

$q = mysqli_query($kon, "SELECT * FROM users WHERE LOWER(TRIM(email))='$email_norm' LIMIT 1");
$user = mysqli_fetch_assoc($q);

if ($user && password_verify($pass, $user['password_hash'])) {
    // Ukloni hash iz sesije radi bezbednosti
    unset($user['password_hash']);
    $_SESSION['user'] = $user;

    echo json_encode([
        'ok'   => true,
        'role' => $user['role'] ?? 'student',
        'email'=> $user['email']
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok'=>false,'error'=>'Neispravan email ili lozinka.'], JSON_UNESCAPED_UNICODE);
