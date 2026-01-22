<?php
// db.php — konekcija sa bazom (premešteno iz /config/konekcija.php)
if (session_status()===PHP_SESSION_NONE) session_start();

$kon = mysqli_connect("localhost","root","","pva_skola");
if (!$kon) { die("Greška pri konekciji: " . mysqli_connect_error()); }
mysqli_set_charset($kon, "utf8mb4");
?>
