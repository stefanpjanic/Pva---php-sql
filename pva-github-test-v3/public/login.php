<?php 
if (session_status()===PHP_SESSION_NONE) session_start(); 
require __DIR__.'/includes/db.php'; 
include '_header.php'; 
?>

<div class="card" style="max-width:600px;margin:20px auto;text-align:center;">
  <h2>Prijava</h2>

  <!-- Mesto za greške -->
  <div id="login_err" class="err" style="display:none;"></div>

  <!-- Forma za login -->
  <form id="loginForm" onsubmit="return false;" style="display:grid;gap:10px;">
    <label>Email:<br>
      <input type="text" name="email" id="email" required>
    </label>
    <label>Lozinka:<br>
      <input type="password" name="pass" id="pass" required>
    </label>
    <button type="submit" id="btnLogin">Prijavi se</button>
  </form>
</div>

<script>
// AJAX login sa fetch
document.getElementById('loginForm').addEventListener('submit', async function(){
  const email = document.getElementById('email').value.trim();
  const pass  = document.getElementById('pass').value;
  const errBox = document.getElementById('login_err');

  errBox.style.display = 'none'; 
  errBox.textContent = '';

  // Napravi formData za POST
  const formData = new FormData();
  formData.append('email', email);
  formData.append('pass', pass);

  try {
    const resp = await fetch('login_action.php', { method:'POST', body: formData });
    const data = await resp.json();

    if (data.ok) {
      // Uspešno logovanje → preusmeri
      window.location.href = 'index.php';
    } else {
      errBox.textContent = data.error || 'Neispravan email ili lozinka.';
      errBox.style.display = 'block';
    }
  } catch (e) {
    errBox.textContent = 'Greška na serveru.';
    errBox.style.display = 'block';
  }
});
</script>

<?php include '_footer.php'; ?>
