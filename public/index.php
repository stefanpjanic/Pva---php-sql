<?php
require __DIR__.'/includes/db.php'; //konekcija na bazu
include '_header.php';                        //ukljucivanje zajednickog headera tj menija

// FILTERI
$language = isset($_GET['language']) ? mysqli_real_escape_string($kon, $_GET['language']) : ''; //proverava da li je u formu izabrano 'language' ako da uzmi njenu vrednost, ako ne ''
$level    = isset($_GET['level'])    ? mysqli_real_escape_string($kon, $_GET['level'])    : '';
$q        = isset($_GET['q'])        ? mysqli_real_escape_string($kon, $_GET['q'])        : '';

// UPIT
$sql = "SELECT * FROM courses WHERE 1=1";
if ($language !== '') $sql .= " AND language='$language'";                            //odabir select AND language
if ($level !== '')    $sql .= " AND level='$level'";                                  //odabir select AND Level
if ($q !== '')        $sql .= " AND (title LIKE '%$q%' OR description LIKE '%$q%')";  //za pretragu po imenu
$sql .= " ORDER BY created_at DESC";                                                  //sortiranje                         
$rs = mysqli_query($kon, $sql);                                                       //izvrsavanje sql upita na ovoj konekciji
?>

<!-- //Filter forma -->
<div class="card">
  <form method="get" class="filters">
    <input type="text" name="q" placeholder="Pretraga..." value="<?= htmlspecialchars($q) ?>">  <!-- da u textboxu ostanu slova nakon pretrage -->
    <select name="language">
      <option value="">Jezik</option>
      <?php foreach (['Engleski','Nemački','Francuski','Italijanski','Španski','Srpski'] as $l): ?>
        <option value="<?= $l ?>" <?= $language===$l ? 'selected' : '' ?>><?= $l ?></option>
      <?php endforeach; ?>
    </select>
    <select name="level">
      <option value="">Nivo</option>
      <?php foreach (['A1','A2','B1','B2','C1','C2'] as $lv): ?>
        <option value="<?= $lv ?>" <?= $level===$lv ? 'selected' : '' ?>><?= $lv ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filtriraj</button>
    <a class="btn" href="index.php">Poništi filter</a>
  </form>
</div>
<!-- Lista kurseva -->
<div class="courses-grid">
<?php if ($rs && mysqli_num_rows($rs) > 0): ?>
  <?php while ($c = mysqli_fetch_assoc($rs)): ?>
    <article class="course-card">
      <div class="course-card__body">
        <h3 class="course-card__title">
          <?= htmlspecialchars($c['title']) ?> (<?= htmlspecialchars($c['level']) ?>)
        </h3>

        <div class="course-card__row">
          <span class="course-card__label">Jezik:</span>
          <span class="course-card__value"><?= htmlspecialchars($c['language']) ?></span>
        </div>

        <div class="course-card__row">
          <span class="course-card__label">Cena:</span>
          <span class="course-card__value">
            <?= number_format((float)$c['price'], 2, ',', '.') ?> RSD
          </span>
        </div>

        <p class="course-card__desc">
          <?php
            $desc  = trim($c['description'] ?? '');
            $short = mb_strlen($desc) > 260 ? mb_substr($desc, 0, 260).'…' : $desc;
            echo nl2br(htmlspecialchars($short));
          ?>
        </p>
      </div>

      <div class="course-card__footer">
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'student'): ?>
          <form method="post" action="upis.php" style="width:90%;max-width:420px;">
            <input type="hidden" name="course_id" value="<?= (int)$c['id'] ?>">
            <button type="submit" class="course-card__btn">Upiši se</button>
          </form>
        <?php else: ?>
          <button type="button" class="course-card__btn"
                  onclick="alert('Morate biti prijavljeni da biste se upisali na kurs.'); location.href='login.php';">
            Upiši se
          </button>
        <?php endif; ?>
      </div>
    </article>
  <?php endwhile; ?>
<?php else: ?>
  <div class="card" style="grid-column:1/-1;text-align:center;">
    Nema kurseva po zadatim kriterijumima.
  </div>
<?php endif; ?>
</div>

<?php include '_footer.php'; ?>
