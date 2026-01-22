<?php
include '_header.php';

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
  echo '<div class="card" style="max-width:700px;margin:20px auto;text-align:center;"><p class="err">Samo admin može pristupiti ovoj strani.</p></div>';
  include '_footer.php';
  exit;
}
?>
<div class="card" style="max-width:900px;margin:20px auto;">
  <h2>Admin panel</h2>
  <p>Izaberite sekciju koju želite da uređujete:</p>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-top:16px;">
    <div class="card" style="margin:0;">
      <h3 style="margin-top:0;">Galerija</h3>
      <p>Dodavanje/brisanje galerija i slika.</p>
      <a class="btn" href="galerija_admin.php" style="display:inline-block;padding:10px 14px;border-radius:8px;">Otvori</a>
    </div>

    <div class="card" style="margin:0;">
      <h3 style="margin-top:0;">Kursevi</h3>
      <p>Upravljanje kursevima.</p>
      <a class="btn" href="admin_kursevi.php" style="display:inline-block;padding:10px 14px;border-radius:8px;">Otvori</a>
    </div>

    <div class="card" style="margin:0;">
      <h3 style="margin-top:0;">Polaznici</h3>
      <p>Pregled i upravljanje upisima.</p>
      <a class="btn" href="admin_upisi.php" style="display:inline-block;padding:10px 14px;border-radius:8px;">Otvori</a>
    </div>
  </div>
</div>
<?php include '_footer.php'; ?>
