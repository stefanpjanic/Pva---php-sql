<?php require __DIR__.'/includes/db.php'; include '_header.php';
$errors=[]; $info='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $ime = trim($_POST['ime'] ?? '');
  $prezime = trim($_POST['prezime'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['pass'] ?? '';

  if ($ime===''||$prezime===''||$email===''||$pass===''){
    $errors[] = "SVA POLJA MORAJU BITI UNETA.";
  }
  if ($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL)){
    $errors[] = "EMAIL NIJE U DOBROM FORMATU.";
  }
  if ($pass!=='' && strlen($pass)<8){
    $errors[] = "ŠIFRA NIJE U DOBROM FORMATU.";
  }

  if (!$errors){
    $emailEsc = mysqli_real_escape_string($kon,$email);
    $q = mysqli_query($kon,"SELECT id FROM users WHERE email='$emailEsc'");
    if (mysqli_num_rows($q)>0){
      $errors[] = "Korisnik sa ovim email-om već postoji.";
    } else {
      $ime = mysqli_real_escape_string($kon,$ime);
      $prezime = mysqli_real_escape_string($kon,$prezime);
      $hash = password_hash($pass,PASSWORD_DEFAULT);
      mysqli_query($kon,"INSERT INTO users(first_name,last_name,email,password_hash,role)
                        VALUES('$ime','$prezime','$emailEsc','$hash','student')");
      $info = "Registracija uspešna. Možete se prijaviti.";
    }
  }
}
?>
<div class="card" style="max-width:600px;margin:20px auto;text-align:center;">
  <h2>Registracija</h2>
  <?php foreach($errors as $e) echo "<p class='err'>$e</p>"; ?>
  <?php if($info) echo "<p class='info'>$info</p>"; ?>
  <form method="post" style="display:grid;gap:10px;">
    <label>Ime:<br><input name="ime" value="<?= htmlspecialchars($_POST['ime'] ?? '') ?>"></label>
    <label>Prezime:<br><input name="prezime" value="<?= htmlspecialchars($_POST['prezime'] ?? '') ?>"></label>
    <label>Email:<br><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label>
    <label>Lozinka:<br><input type="password" name="pass"></label>
    <button type="submit">Registruj se</button>
  </form>
</div>
<?php include '_footer.php'; ?>
