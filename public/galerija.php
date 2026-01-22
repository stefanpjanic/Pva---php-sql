
<?php require __DIR__.'/includes/db.php'; include '_header.php'; ?><div class="card" style="max-width:1000px;margin:80px auto;">
  <h2>Galerije</h2>
  <?php $gals = mysqli_query($kon,"SELECT * FROM galleries ORDER BY created_at DESC"); ?>
  <div style="display:flex;flex-wrap:wrap;gap:12px;">
    <?php while($g=mysqli_fetch_assoc($gals)):
      $cnt = mysqli_fetch_assoc(mysqli_query($kon,"SELECT COUNT(*) c FROM gallery_images WHERE gallery_id=".$g['id']))['c']; ?>
      <a class="gallery-card" href="galerija_view.php?id=<?= $g['id'] ?>" style="text-decoration:none; width:calc(33% - 8px); min-width:260px;">
        <h3 style="margin:0;"><?= htmlspecialchars($g['title']) ?></h3>
        <p style="margin:6px 0 0 0; color:#555;">Slika: <?= (int)$cnt ?></p>
      </a>
    <?php endwhile; ?>
  </div>
</div>
<?php include '_footer.php'; ?>
