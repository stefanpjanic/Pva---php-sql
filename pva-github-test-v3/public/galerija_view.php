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
<?php require __DIR__.'/includes/db.php'; include '_header.php';
$id = intval($_GET['id'] ?? 0);
$gal = mysqli_fetch_assoc(mysqli_query($kon,"SELECT * FROM galleries WHERE id=$id"));
if(!$gal){
  echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'><p class='err'>Galerija ne postoji.</p></div>";
  include '_footer.php'; exit;
}
$imgs = mysqli_query($kon,"SELECT * FROM gallery_images WHERE gallery_id=$id ORDER BY created_at DESC");
?>
<div class="card" style="max-width:1000px;margin:20px auto;">
  <h2><?= htmlspecialchars($gal['title']) ?></h2>
  <div style="display:grid;grid-template-columns:repeat(2, 1fr);gap:20px;max-width:900px;margin:0 auto;">
    <?php while($im=mysqli_fetch_assoc($imgs)): ?>
      <div class="card" style="padding:8px;">
      <img src="<?= htmlspecialchars($im['file_path']) ?>" alt="" style="width:100%;height:300px;object-fit:cover;border-radius:6px;">

      </div>
    <?php endwhile; ?>
  </div>
  <div style="text-align:center; margin-top:20px;">
    <button onclick="history.back()" 
            style="background:#E65100; color:#fff; border:none; padding:10px 20px; 
                   border-radius:6px; cursor:pointer; font-size:16px;">
      Nazad
    </button>
</div>
</div>
<?php include '_footer.php';?>
