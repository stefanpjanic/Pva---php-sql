<?php require __DIR__.'/includes/db.php'; include '_header.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin'){
  echo '<div class="card" style="max-width:600px;margin:20px auto;text-align:center;"><p class="err">Samo admin može pristupiti ovoj strani.</p></div>';
  include '_footer.php'; exit;
}

$errors=[]; $info='';

/* =============== OBRADA FORMI =============== */
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $akcija = $_POST['akcija'] ?? '';

  if ($akcija==='create'){
    $title = trim($_POST['title'] ?? '');
    $language = trim($_POST['language'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title==='' || $language==='' || $level==='' || $price==='') $errors[]="SVA POLJA MORAJU BITI UNETA.";
    if ($price!=='' && !is_numeric($price)) $errors[]="CENA NIJE U DOBROM FORMATU.";

    if (empty($errors)){
      $title = mysqli_real_escape_string($kon,$title);
      $language = mysqli_real_escape_string($kon,$language);
      $level = mysqli_real_escape_string($kon,$level);
      $price = floatval($price);
      $description = mysqli_real_escape_string($kon,$description);
      $ok = mysqli_query($kon, "INSERT INTO courses (title,language,level,price,description) VALUES ('$title','$language','$level',$price,'$description')");
      $info = $ok ? "Kurs dodat." : "Greška pri dodavanju.";
    }
  }

  if ($akcija==='update'){
    $id = intval($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $language = trim($_POST['language'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($id<=0) $errors[]="ID nije validan.";
    if ($title==='' || $language==='' || $level==='' || $price==='') $errors[]="SVA POLJA MORAJU BITI UNETA.";
    if ($price!=='' && !is_numeric($price)) $errors[]="CENA NIJE U DOBROM FORMATU.";

    if (empty($errors)){
      $title = mysqli_real_escape_string($kon,$title);
      $language = mysqli_real_escape_string($kon,$language);
      $level = mysqli_real_escape_string($kon,$level);
      $price = floatval($price);
      $description = mysqli_real_escape_string($kon,$description);
      $ok = mysqli_query($kon, "UPDATE courses SET title='$title',language='$language',level='$level',price=$price,description='$description' WHERE id=$id");
      $info = $ok ? "Sačuvano." : "Greška pri izmeni.";
    }
  }

  if ($akcija==='delete'){
    $id = intval($_POST['id'] ?? 0);
    if ($id<=0) $errors[]="ID nije validan.";
    if (empty($errors)){
      $ok = mysqli_query($kon, "DELETE FROM courses WHERE id=$id");
      $info = $ok ? "Obrisano." : "Greška pri brisanju.";
    }
  }
}

/* =============== PODACI =============== */
$kursevi = mysqli_query($kon, "SELECT * FROM courses ORDER BY created_at DESC");

?>
<!-- Forma: DODAJ KURS (zadržavamo stil, samo kompaktno) -->
<div class="card" style="max-width:1000px;margin:20px auto;">
  <h2 style="text-align:center;margin-top:0;">Kursevi (Admin)</h2>
  <?php if ($errors){ echo '<div class="err">'; foreach($errors as $e) echo '<p>'.htmlspecialchars($e).'</p>'; echo '</div>'; } ?>
  <?php if ($info){ echo '<p class="info">'.htmlspecialchars($info).'</p>'; } ?>

  <h3 style="margin-bottom:10px;">Dodaj novi kurs</h3>
  <form method="post" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-start;">
    <input type="hidden" name="akcija" value="create">
    <label style="flex:1 1 240px;">Naziv<br>
      <input name="title" style="width:100%;max-width:280px;">
    </label>
    <label style="flex:0 1 160px;">Jezik<br>
      <select name="language" style="width:100%;max-width:160px;">
        <option>Engleski</option><option>Nemački</option><option>Francuski</option>
        <option>Italijanski</option><option>Španski</option><option>Srpski</option>
      </select>
    </label>
    <label style="flex:0 1 110px;">Nivo<br>
      <select name="level" style="width:100%;max-width:110px;">
        <option>A1</option><option>A2</option><option>B1</option><option>B2</option><option>C1</option><option>C2</option>
      </select>
    </label>
    <label style="flex:0 1 140px;">Cena (RSD)<br>
      <input name="price" style="width:100%;max-width:140px;">
    </label>
    <label style="flex:1 1 100%;">Opis<br>
      <textarea name="description" rows="2" style="width:100%;max-width:1000px;"></textarea>
    </label>
    <button>Dodaj</button>
  </form>
</div>

<!-- Postojeći kursevi: KOMPAKTNA TABELA KOJA STANE U STRANICU -->
<div class="card" style="max-width:1000px;margin:20px auto;">
  <h3 style="margin:0 0 10px 0;">Postojeći kursevi</h3>

  <!-- SCROLL KONTEJNER ZA TABELU -->
  <div style="width:100%;overflow:auto;">
    <table class="table" style="min-width:840px; width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="width:50px;">ID</th>
          <th style="width:220px;">Naziv</th>
          <th style="width:140px;">Jezik</th>
          <th style="width:80px;">Nivo</th>
          <th style="width:120px;">Cena</th>
          <th style="width:320px;">Opis</th>
          <th style="width:150px;">Akcije</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($kursevi && mysqli_num_rows($kursevi)>0): while($c=mysqli_fetch_assoc($kursevi)): ?>
        <tr>
          <form method="post" style="display:contents;">
            <td style="white-space:nowrap;">
              <?= $c['id'] ?>
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <input type="hidden" name="akcija" value="update">
            </td>
            <td>
              <input name="title" value="<?= htmlspecialchars($c['title']) ?>" 
                     style="width:100%;max-width:220px;">
            </td>
            <td>
              <input name="language" value="<?= htmlspecialchars($c['language']) ?>" 
                     style="width:100%;max-width:140px;">
            </td>
            <td>
              <input name="level" value="<?= htmlspecialchars($c['level']) ?>" 
                     style="width:100%;max-width:80px;">
            </td>
            <td>
              <input name="price" value="<?= htmlspecialchars($c['price']) ?>" 
                     style="width:100%;max-width:120px;">
            </td>
            <td>
              <textarea name="description" rows="2" 
                        style="width:100%;max-width:320px;resize:vertical;"><?= htmlspecialchars($c['description']) ?></textarea>
            </td>
            <td style="white-space:nowrap;">
              <button style="padding:6px 10px;">Sačuvaj</button>
          </form>
              <!-- Obrisi u istom redu, zasebna forma -->
              <form method="post" onsubmit="return confirm('Obrisati kurs #<?= $c['id'] ?>?')" style="display:inline;">
                <input type="hidden" name="akcija" value="delete">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button class="btn" style="padding:6px 10px;">Obriši</button>
              </form>
            </td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="7" style="text-align:center;">Nema kurseva.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '_footer.php'; ?>
