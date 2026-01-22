<?php
// public/classes/api/courses.php
// JSON servis za listu kurseva sa opcionalnim filtriranjem.
// Primer poziva:
//   /public/classes/api/courses.php
//   /public/classes/api/courses.php?language=Engleski
//   /public/classes/api/courses.php?level=B2
//   /public/classes/api/courses.php?q=poslovni

// --- HTTP headeri ---
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');        // po potrebi ograniči na tvoj domen
header('Access-Control-Allow-Methods: GET');
header('Cache-Control: no-store');

// --- Učitaj konekciju i klasu ---
require_once dirname(__DIR__, 2) . '/includes/db.php'; // izlazi 3 nivoa gore iz /public/classes/api/
require_once dirname(__DIR__, 1) . '/Kurs.php';             // Kurs.php je u /public/classes/

$kurs = new Kurs($kon);

// --- Filtri iz query stringa ---
$filter = [
    'language' => $_GET['language'] ?? '',
    'level'    => $_GET['level'] ?? '',
    'q'        => $_GET['q'] ?? '',
];

try {
    $data = $kurs->all($filter);

    // --- JSON izlaz ---
    echo json_encode([
        'ok'    => true,
        'count' => count($data),
        'data'  => $data
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'     => false,
        'error'  => 'Server error',
        'detail' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
