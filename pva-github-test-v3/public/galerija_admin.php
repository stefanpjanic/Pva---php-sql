<style>
  .gallery-card {
  background-color: #E65100;
  color: #fff;
  transition: background-color 0.3s ease;
}
.gallery-card:hover {
  background-color: #000;
}
</style>
<!-- Proveravanje admina -->
<?php require __DIR__.'/includes/db.php'; include '_header.php';if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){
  echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'><p class='err'>Samo admin.</p></div>";
  include '_footer.php'; exit;
}
require '_upload.php';

$errors=[]; $info=''; //Definisanje promenjivih za prikaz poruka prilikom greske/uspeha

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $akcija = $_POST['akcija'] ?? '';

  if ($akcija==='create_gallery'){
    $title = trim($_POST['title'] ?? '');
    if ($title==='') $errors[]="NASLOV MORA BITI UNET.";
    if (empty($errors)){
      $title = mysqli_real_escape_string($kon,$title);
      mysqli_query($kon,"INSERT INTO galleries (title) VALUES ('$title')");
      $info = "Galerija kreirana.";
    }
  }

  if ($akcija==='add_image'){
    $gal_id = intval($_POST['gallery_id'] ?? 0);
    if ($gal_id<=0) $errors[]="GALERIJA NIJE ODABRANA.";
    if (empty($errors)){
      $count = count($_FILES['images']['name'] ?? []);
      $okCount=0;
      for($i=0;$i<$count;$i++){
        $_FILES['_one'] = [
          'name' => $_FILES['images']['name'][$i] ?? '',
          'type' => $_FILES['images']['type'][$i] ?? '',
          'tmp_name' => $_FILES['images']['tmp_name'][$i] ?? '',
          'error' => $_FILES['images']['error'][$i] ?? 4,
          'size' => $_FILES['images']['size'][$i] ?? 0,
        ];
        list($ok,$msg,$rel) = save_image_upload('_one','gallery');
        if ($ok){
          $rel_sql = mysqli_real_escape_string($kon,$rel);
          mysqli_query($kon,"INSERT INTO gallery_images (gallery_id,file_path) VALUES ($gal_id,'$rel_sql')");
          $okCount++;
        } else {
          $errors[] = $msg;
        }
      }
      if ($okCount>0) $info = "Dodata $okCount slika.";
      if ($okCount===0 && empty($errors)) $errors[]="Nijedna slika nije dodata.";
    }
  }
}

$gals = mysqli_query($kon,"SELECT * FROM galleries ORDER BY created_at DESC");
?>
<div class="card" style="max-width:1000px;margin:20px auto;">
  <h2>Galerija (Admin)</h2>
  <?php if ($errors){ echo '<div class="err">'; foreach($errors as $e) echo "<p>".htmlspecialchars($e)."</p>"; echo '</div>'; } ?>
  <?php if ($info){ echo '<p class="info">'.htmlspecialchars($info).'</p>'; } ?>

  <h3>Kreiraj novu galeriju</h3>
  <form method="post" style="display:flex;gap:10px;align-items:center;">
    <input type="hidden" name="akcija" value="create_gallery">
    <input name="title" placeholder="Naziv galerije" style="min-width:280px;">
    <button>Kreiraj</button>
  </form>

  <hr>

  <h3>Dodaj slike u postojeću galeriju</h3>
  <form method="post" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
    <input type="hidden" name="akcija" value="add_image">
    <select name="gallery_id" required>
      <option value="">-- odaberi galeriju --</option>
      <?php while($g=mysqli_fetch_assoc($gals)): ?>
        <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['title']) ?></option>
      <?php endwhile; ?>
    </select>
    <input type="file" name="images[]" accept=".jpg,.jpeg,.png,.gif,.webp" multiple required>
    <button>Dodaj slike</button>
  </form>

  <p style="margin-top:8px;color:#555;">Dozvoljeni formati: JPG/PNG/GIF/WEBP, max 3MB po slici.</p>
</div>
<?php include '_footer.php'; ?>
