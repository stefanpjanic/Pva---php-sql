<?php
require __DIR__.'/../includes/db.php';
header('Content-Type: application/json; charset=utf-8');

$language = mysqli_real_escape_string($kon, $_GET['language'] ?? '');
$level    = mysqli_real_escape_string($kon, $_GET['level'] ?? '');
$q        = mysqli_real_escape_string($kon, $_GET['q'] ?? '');

$sql = "SELECT id, title, language, level, price, description, created_at FROM courses WHERE 1=1";
if ($language !== '') $sql .= " AND language='$language'";
if ($level !== '')    $sql .= " AND level='$level'";
if ($q !== '')        $sql .= " AND (title LIKE '%$q%' OR description LIKE '%$q%')";
$sql .= " ORDER BY created_at DESC LIMIT 200";

$rs = mysqli_query($kon, $sql);
$rows = [];
while($r = mysqli_fetch_assoc($rs)) $rows[] = $r;

echo json_encode([
  'count' => count($rows),
  'filters' => ['language'=>$language,'level'=>$level,'q'=>$q],
  'data' => $rows
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
