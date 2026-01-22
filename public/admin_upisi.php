<?php
require __DIR__.'/includes/db.php';
include '_header.php';

// provera admina
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  echo "<div class='card' style='max-width:700px;margin:20px auto;text-align:center;'>
          <p class='err'>Samo administrator ima pristup ovoj stranici.</p>
        </div>";
  include '_footer.php'; exit;
}

/*  odobri/odbij */
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['enrollment_id'], $_POST['action'])) {
  $id = (int)$_POST['enrollment_id'];
  $new = ($_POST['action']==='approve') ? 'odobreno' : 'odbijeno'; 
  mysqli_query($kon, "UPDATE enrollments SET status='$new' WHERE id=$id");
}

/*PRIJAVE NA ČEKANJU*/
$pending = mysqli_query($kon, "
  SELECT e.id, e.enrolled_at, e.status,
         u.first_name, u.last_name, u.email,
         c.title AS course_title
  FROM enrollments e
  JOIN users   u ON u.id = e.user_id
  JOIN courses c ON c.id = e.course_id
  WHERE e.status='na_cekanju'
  ORDER BY e.enrolled_at ASC
");

/*POLAZNICI PO KURSU*/
$courses = mysqli_query($kon, "SELECT id, title FROM courses ORDER BY title");
$cid     = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

$sql = "SELECT u.first_name, u.last_name, u.email, e.status, e.enrolled_at, c.title AS course_title
        FROM enrollments e
        JOIN users   u ON u.id = e.user_id
        JOIN courses c ON c.id = e.course_id
        WHERE 1=1";

if ($cid > 0) { $sql .= " AND c.id=$cid"; }
$sql .= " AND e.status='odobreno' ORDER BY u.last_name,u.first_name";

$byCourse = mysqli_query($kon, $sql);

function nice_status($s){
  return $s==='na_cekanju' ? 'na čekanju' : ($s==='odobreno' ? 'odobreno' : ($s==='odbijeno' ? 'odbijeno' : 'završen'));
}
?>

<div class="card" style="max-width:1100px;margin:20px auto;">
  <h2>Prijave na kurseve</h2>
  <p style="margin-top:-10px;color:#666;">Sve prijave koje su trenutno na čekanju. Odobri/Odbij iz kolone Akcija.</p>

  <div style="overflow:auto;">
  <table style="border:1px solid black; border-collapse:collapse; width:100%; text-align:left;">
    <tr style="background:#f5f5f5;">
      <th style="border:1px solid black; padding:6px;">Ime</th>
      <th style="border:1px solid black; padding:6px;">Prezime</th>
      <th style="border:1px solid black; padding:6px;">Email</th>
      <th style="border:1px solid black; padding:6px;">Kurs</th>
      <th style="border:1px solid black; padding:6px;">Status</th>
      <th style="border:1px solid black; padding:6px;">Akcija</th>
    </tr>
    <?php
    $any = false;
    while ($r = $pending ? mysqli_fetch_assoc($pending) : null):
      if (!$r) break;
      $any = true;
    ?>
      <tr>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['first_name']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['last_name']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['email']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['course_title']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars(nice_status($r['status'])) ?></td>
        <td style="border:1px solid black; padding:6px; text-align:center;">
          <form method="post" style="display:inline;">
            <input type="hidden" name="enrollment_id" value="<?= (int)$r['id'] ?>">
            <button type="submit" name="action" value="approve" 
              style="padding:4px 10px; margin-right:6px; background:#2e7d32; color:white; border:none; cursor:pointer;">
              Odobri
            </button>
            <button type="submit" name="action" value="reject" 
              style="padding:4px 10px; background:#b71c1c; color:white; border:none; cursor:pointer;">
              Odbij
            </button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    <?php if (!$any): ?>
      <tr>
        <td colspan="6" style="border:1px solid black; padding:6px; text-align:center;">
          Nema prijava na čekanju.
        </td>
      </tr>
    <?php endif; ?>
  </table>
</div>
</div>

<div class="card" style="max-width:1100px;margin:20px auto;">
  <h2>Polaznici po kursu</h2>
  <form method="get" style="margin-bottom:12px;">
    <label>Kurs:
      <select name="course_id" onchange="this.form.submit()">
        <option value="0">— izaberi kurs —</option>
        <?php while($c = mysqli_fetch_assoc($courses)): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $cid===(int)$c['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['title']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label>
    <noscript><button class="btn" type="submit">Prikaži</button></noscript>
  </form>

  <div style="overflow:auto;">
  <table style="border:1px solid black; border-collapse:collapse; width:100%; text-align:left;">
    <tr style="background:#f5f5f5;">
      <th style="border:1px solid black; padding:6px;">Ime</th>
      <th style="border:1px solid black; padding:6px;">Prezime</th>
      <th style="border:1px solid black; padding:6px;">Email</th>
      <th style="border:1px solid black; padding:6px;">Kurs</th>
      <th style="border:1px solid black; padding:6px;">Status</th>
      <th style="border:1px solid black; padding:6px;">Prijavljen</th>
    </tr>
    <?php
    $any2 = false;
    while ($r = $byCourse ? mysqli_fetch_assoc($byCourse) : null):
      if (!$r) break;
      $any2 = true;
    ?>
      <tr>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['first_name']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['last_name']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['email']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['course_title']) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars(nice_status($r['status'])) ?></td>
        <td style="border:1px solid black; padding:6px;"><?= htmlspecialchars($r['enrolled_at']) ?></td>
      </tr>
    <?php endwhile; ?>
    <?php if (!$any2): ?>
      <tr>
        <td colspan="6" style="border:1px solid black; padding:6px; text-align:center;">
          Nema (odobrenih) polaznika za izabrani kurs.
        </td>
      </tr>
    <?php endif; ?>
  </table>
</div>

</div>

<?php include '_footer.php'; ?>
