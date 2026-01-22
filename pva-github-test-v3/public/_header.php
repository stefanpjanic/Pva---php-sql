<?php if (session_status()===PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="sr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lingo Nova</title>
<style>

  
  html, body{height:100%;}
  /* Sticky footer layout: sadržaj raste, footer ide na dno kada je stranica "kratka" */
  body{min-height:100vh; display:flex; flex-direction:column; padding-top:120px; margin:0; font-family:Arial, sans-serif; background:#f5f5f5;}
  *{ box-sizing:border-box; }

  .main-nav{
  width: 100%;
  background: #000;
  box-shadow: 0 2px 8px rgba(0,0,0,.08);
  padding: 15px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  height: var(--header-h);
  }
  
  .nav-logo{
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .site-title
  {
  font-weight:700;font-size:20px;color:#E65100;
  }
  .nav-links{
  display:flex;align-items:center;gap:20px;padding:20px;padding-right:50px;
  }

  /* Badge sa imenom ulogovanog korisnika */
  .nav-user{
    display:inline-flex;
    align-items:center;
    padding:8px 12px;
    border:1px solid #E65100;
    border-radius:999px;
    color:#E65100;
    font-weight:700;
    font-size:14px;
    white-space:nowrap;
  }
  .nav-user:hover{ border-color:#fff; color:#fff; }

  .admin-panel-link{ font-weight:700; }

  nav a{ color:#E65100; text-decoration:none; }
  nav a:hover{ color:#fff; text-decoration:none; }

  a{ color:#E65100; text-decoration:none; }
  a:hover{ color:white; text-decoration:none; }
 
  .err{ color:red; margin:0; font-weight:bold; }
  .info{ color:green; margin:0; font-weight:bold; }

  input,select,textarea,button,.btn{ font-size:16px; padding:8px 10px; border:1px solid #ddd; border-radius:6px }

  button,.btn{ background:#E65100; color:#fff; border:none; cursor:pointer }
  button:hover,.btn:hover{ background:#FF5722 }

  .wrap{ max-width:1000px; margin:0 auto; padding:10px; flex:1 0 auto; width:100%; }

  .card{ background:#fff; padding:20px; margin:10px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.08) }

  .courses-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap:18px;
  }
  .course-card{
    background:#fff;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    padding:22px;
    display:flex;
    flex-direction:column;
    min-height:420px;
    border:1px solid black;
  }
  .course-card__body{
    display:flex;
    flex-direction:column;
    gap:12px;
    flex:1 1 auto;
  }
  .course-card__title{ margin:0 0 6px 0; line-height:1.25; }
  .course-card__row{ display:flex; align-items:baseline; gap:8px; }
  .course-card__label{ font-weight:700; }
  .course-card__value{ font-weight:400; }
  .course-card__desc{ margin:6px 0 0 0; line-height:1.5; }
  .course-card__footer{
    margin-top:16px;
    display:flex; justify-content:center;
  }
  .course-card__btn{
    width:90%; max-width:420px;
    background:#E65100; color:#fff; border:none;
    border-radius:8px; padding:12px 14px; font-size:16px; cursor:pointer;
  }
  .course-card__btn:hover{ background:#FF5722; 
  }
  .gallery-card {
  background-color: #E65100;   /* narandžasta pozadina */
  color: #fff;                 /* beli tekst */
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,.08);
  text-decoration: none;
  transition: background-color 0.3s ease, color 0.3s ease;
  display: block; /* da se ponaša kao box, ne kao inline link */
}

/* Naslovi i paragrafi unutar kartice */
.gallery-card h3,
.gallery-card p {
  color: #fff;   /* uvek beli tekst unutar kartice */
  margin: 0;
}

/* Hover efekat */
.gallery-card:hover {
  background-color: #000;  /* crna pozadina */
  color: #fff;             /* tekst ostaje beo */
}

  .admin-select {
  background:#000;
  color:#E65100;
  border:1px solid #E65100;
  padding:8px 36px 8px 12px;
  border-radius:6px;
  font-size:16px;
  cursor:pointer;
  outline:none;
  -webkit-appearance:none;
  -moz-appearance:none;
  appearance:none;
  position:relative;
  background-image: url("data:image/svg+xml;utf8,<svg fill='%23E65100' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 18px;
  text-align:center;
}
.admin-select:hover,
.admin-select:focus {
  color:#fff;
  border-color:#fff;
  background-image: url("data:image/svg+xml;utf8,<svg fill='%23ffffff' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
}
.admin-select option[disabled] {
  color:#777;
  font-weight:bold;
  text-align:center;
}
.admin-select option{
  color:#000;
}
</style>
</head>
<body>
<?php
  $user = $_SESSION['user'] ?? null;
  $role = $user['role'] ?? null;
  $displayName = '';
  if ($user) {
    $displayName = trim(($user['first_name'] ?? '').' '.($user['last_name'] ?? ''));
    if ($displayName === '') $displayName = $user['email'] ?? 'Korisnik';
  }
?>
<nav class="main-nav">
  <div class="nav-logo">
  <a href="index.php" class="nav-logo" style="text-decoration: none;">
    <img src="uploads/lingologo.jpg" alt="Lingo Nova" style="height:80px; ">
    <span class="site-title">Lingo Nova</span></a>
  </div>
  <div class="nav-links">
    <a href="index.php">Početna</a>
    <a href="galerija.php">Galerija</a>
    <?php if (!isset($_SESSION['user'])): ?>
      <a href="register.php">Registracija</a>
      <a href="login.php">Prijava</a>
    <?php else: ?>
      <?php if ($role === 'admin'): ?>
      <a href="admin_panel.php" class="admin-panel-link">Admin panel</a>
      <?php endif; ?>
      <span class="nav-user"><?= htmlspecialchars($displayName) ?></span>
      <a href="logout.php">Odjava</a>
    <?php endif; ?>
  </div>
</nav>
<div class="wrap">
