<?php
require __DIR__.'/../includes/db.php';
echo "<pre>Počinjem kreiranje/izmenu admin2...\n";
$first = 'Admin2';
$last  = 'User2';
$email = 'admin2@gmail.com';
$passwordPlain = 'Admin12345'; // promeni po želji (min 8 znakova)
$role = 'admin';
// if (empty($email) || empty($passwordPlain)) {
//     echo "Email ili lozinka su prazni. Prekid.\n";
//     exit;
// }
$email_norm = strtolower(trim($email));
$esc_email = mysqli_real_escape_string($kon, $email_norm);
// napravi hash
$hash = password_hash($passwordPlain, PASSWORD_DEFAULT);
// pokušaj da li već postoji korisnik sa tim email-om (trim+lower)
$q = "SELECT id,email,role FROM users WHERE LOWER(TRIM(email)) = '$esc_email' LIMIT 1";
$rs = mysqli_query($kon, $q);
$row = mysqli_fetch_assoc($rs);
if ($row) {
    // update: postavi novu šifru i rolu
    $update = "UPDATE users
               SET password_hash = '".mysqli_real_escape_string($kon,$hash)."',
                   role = '".mysqli_real_escape_string($kon,$role)."',
                   first_name = '".mysqli_real_escape_string($kon,$first)."',
                   last_name = '".mysqli_real_escape_string($kon,$last)."'
               WHERE id = ".intval($row['id'])." LIMIT 1";
    mysqli_query($kon, $update);
    echo "POSTOJEĆI KORISNIK AŽURIRAN (id: {$row['id']}).\n";
} else {
    $ins = "INSERT INTO users (first_name,last_name,email,password_hash,role)
            VALUES (
              '".mysqli_real_escape_string($kon,$first)."',
              '".mysqli_real_escape_string($kon,$last)."',
              '".mysqli_real_escape_string($kon,$email)."',
              '".mysqli_real_escape_string($kon,$hash)."',
              '".mysqli_real_escape_string($kon,$role)."'
            )";
    mysqli_query($kon, $ins);
    echo "DODAT NOVI KORISNIK. Insert id: ".mysqli_insert_id($kon)."\n";
}
$q2 = "SELECT password_hash,email,role FROM users WHERE LOWER(TRIM(email)) = '$esc_email' LIMIT 1";
$rs2 = mysqli_query($kon, $q2);
$r2 = mysqli_fetch_assoc($rs2);
if (!$r2) {
    echo "Neuspeh: ne mogu da pročitam korisnika nakon upsert.\n";
    exit;
}
$ok = password_verify($passwordPlain, $r2['password_hash']);
echo "DB email: ".htmlspecialchars($r2['email'])."\n";
echo "role: ".htmlspecialchars($r2['role'])."\n";
echo "password_verify('".$passwordPlain."') => ".($ok ? "OK" : "FAIL")."\n";

echo "\nKRAJ. OBAVEZNO OBRIŠI ovaj fajl zbog bezbednosti.\n</pre>";
