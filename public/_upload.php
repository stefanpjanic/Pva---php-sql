<?php
function save_image_upload($fieldName, $subdir = 'gallery') //
{
  if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error']!==UPLOAD_ERR_OK) return [false,"Fajl nije poslat.",null]; //provera da li je fajl poslat
  $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];    //spisak dozvoljenih tipova
  $type = @mime_content_type($_FILES[$fieldName]['tmp_name']);
  if (!isset($allowed[$type])) return [false,"Dozvoljene su samo JPG, PNG, GIF, WEBP slike.",null]; //ako tip nije na listi vraca gresku

  if ($_FILES[$fieldName]['size'] > 3*1024*1024) return [false,"Maksimalna veličina slike je 3MB.",null]; //provera velicinu poslatog fajla

  $ext = $allowed[$type];
  $base = bin2hex(random_bytes(8)).".".$ext;

  $destDir = __DIR__."/uploads/$subdir";
  if (!is_dir($destDir)) mkdir($destDir,0777,true);

  $destRel = "uploads/$subdir/".$base;
  $destAbs = __DIR__."/".$destRel;

  if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'],$destAbs)) return [false,"Greška pri snimanju fajla.",null];

  return [true,"OK",$destRel];
}
