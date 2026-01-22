<?php
require __DIR__.'/includes/db.php';
include '_header.php';

if (!isset($_SESSION['user'])) {
  echo "<script>alert('Morate biti prijavljeni da biste se upisali na kurs.');window.location='login.php';</script>";
  exit;
}

$course_id = intval($_POST['course_id'] ?? 0);
$user_id   = intval($_SESSION['user']['id']);

// Ljudski prikaz statusa – USKLAĐEN SA ENUM VREDNOSTIMA U BAZI
function status_label($s) {
  if ($s === 'odobreno') return 'odobreno';
  if ($s === 'odbijeno') return 'odbijeno';
  if ($s === 'zavrseno') return 'završen';
  return 'na čekanju';
}

if ($course_id > 0) {
  // 1) Da li kurs postoji (bezbedno i jasno poručivanje greške)
  $ck = mysqli_query($kon, "SELECT id, title FROM courses WHERE id=$course_id");
  if (!$ck || mysqli_num_rows($ck) === 0) {
    echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'>
            <p class='err'>Traženi kurs ne postoji.</p>
          </div>";
    include '_footer.php'; exit;
  }
  $course = mysqli_fetch_assoc($ck);

  // 2) Da li već postoji upis korisnika na ovaj kurs
  $check = mysqli_query($kon, "SELECT id, status FROM enrollments WHERE user_id=$user_id AND course_id=$course_id LIMIT 1");

  if ($check && mysqli_num_rows($check) > 0) {
    $row   = mysqli_fetch_assoc($check);
    $human = status_label($row['status']);
    echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'>
            <p class='info'>Već imate prijavu za kurs <b>".htmlspecialchars($course['title'])."</b> (status: <b>".htmlspecialchars($human)."</b>).</p>
            <a href='index.php' class='btn' style='margin-top:15px;display:inline-block;'>Povratak na početnu stranu</a>
          </div>";
} else {
    // 3) Novi upis – eksplicitno postavi status na 'na_cekanju'
    $ins = mysqli_query($kon, "
      INSERT INTO enrollments (user_id, course_id, status)
      VALUES ($user_id, $course_id, 'na_cekanju')
    ");

    if ($ins) {
      echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'>
              <p class='info'>Uspešno ste poslali zahtev za upis na kurs <b>".htmlspecialchars($course['title'])."</b>. Status: <b>na čekanju</b>.</p>
              <a href='index.php' class='btn' style='margin-top:15px;display:inline-block;'>Povratak na početnu stranu</a>
            </div>";
    } else {
      echo "<div class='card' style='max-width:600px;margin:20px auto;text-align:center;'>
              <p class='err'>Došlo je do greške pri slanju zahteva. Pokušajte ponovo.</p>
              <p style='color:#777;font-size:12px;'>".htmlspecialchars(mysqli_error($kon))."</p>
              <a href='index.php' class='btn' style='margin-top:15px;display:inline-block;'>Povratak na početnu stranu</a>
            </div>";
    }
}

}

include '_footer.php';
