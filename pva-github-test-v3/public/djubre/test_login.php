<?php
require __DIR__.'/../includes/db.php';

// PODESI:
$email = 'admin@gmail.com';
$newPlain = 'admin12345';

// 1) napravi hash LOKALNO na tvom serveru (nema copy/paste grešaka)
$newHash = password_hash($newPlain, PASSWORD_BCRYPT);

// 2) upiši u bazu
$email_sql = mysqli_real_escape_string($kon, strtolower(trim($email)));
$hash_sql  = mysqli_real_escape_string($kon, $newHash);

$sql = "UPDATE users SET password_hash='$hash_sql' WHERE email='$email_sql' LIMIT 1";
$ok  = mysqli_query($kon, $sql);

if ($ok && mysqli_affected_rows($kon) === 1) {
  echo "OK: Lozinka postavljena za $email na $newPlain<br>Hash: $newHash";
} else {
  echo "GREŠKA: Nije ažurirano. Da li postoji korisnik sa email: $email ?";
}
