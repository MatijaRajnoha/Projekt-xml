<?php
// registracija.php — Registracija korisnika s prepared statementima i hash lozinkom
include 'connect.php';

$msg = '';
$registriranKorisnik = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime      = $_POST['ime'];
    $prezime  = $_POST['prezime'];
    $username = $_POST['username'];
    $lozinka  = $_POST['pass'];
    $lozinka2 = $_POST['passRep'];
    $razina   = 0;

    if ($lozinka !== $lozinka2) {
        $msg = 'Lozinke se ne podudaraju!';
    } else {
        $hashed_password = password_hash($lozinka, PASSWORD_DEFAULT);

        // Provjera postoji li korisnik s tim korisničkim imenom
        $sql = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime = ?";
        $stmt = mysqli_stmt_init($dbc);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
        }

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = 'Korisničko ime već postoji!';
        } else {
            $sql = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_stmt_init($dbc);
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, 'ssssd', $ime, $prezime, $username, $hashed_password, $razina);
                mysqli_stmt_execute($stmt);
                $registriranKorisnik = true;
            }
        }
    }
    mysqli_close($dbc);
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registracija — HRvijesti</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="logo-area">
      <a href="index.php" class="logo">HR<span>vijesti</span><em>:</em></a>
    </div>
    <nav class="main-nav">
      <a href="index.php" class="nav-link">početna</a>
      <a href="kategorija.php?cat=politika" class="nav-link">politika</a>
      <a href="kategorija.php?cat=kultura" class="nav-link">kultura</a>
      <a href="kategorija.php?cat=sport" class="nav-link">sport</a>
      <a href="administracija.php" class="nav-link">administracija</a>
    </nav>
  </div>
</header>

<main class="form-page">
  <h1>Registracija korisnika</h1>

  <?php if ($registriranKorisnik): ?>
    <p style="color:#27ae60; font-size:15px; margin-bottom:16px;">Korisnik je uspješno registriran! <a href="administracija.php">Prijavite se</a></p>
  <?php else: ?>
    <?php if ($msg): ?>
      <p style="color:#c0392b; margin-bottom:16px;"><?php echo htmlspecialchars($msg); ?></p>
    <?php endif; ?>

    <form action="" method="POST" name="registracija" enctype="multipart/form-data">

      <div class="form-item">
        <label for="ime">Ime</label>
        <input type="text" name="ime" id="ime">
        <span id="porukaIme" style="color:#c0392b; font-size:12px;"></span>
      </div>

      <div class="form-item">
        <label for="prezime">Prezime</label>
        <input type="text" name="prezime" id="prezime">
        <span id="porukaPrezime" style="color:#c0392b; font-size:12px;"></span>
      </div>

      <div class="form-item">
        <label for="username">Korisničko ime</label>
        <input type="text" name="username" id="username" autocomplete="off">
        <span id="porukaUsername" style="color:#c0392b; font-size:12px;"></span>
      </div>

      <div class="form-item">
        <label for="pass">Lozinka</label>
        <input type="password" name="pass" id="pass">
        <span id="porukaPass" style="color:#c0392b; font-size:12px;"></span>
      </div>

      <div class="form-item">
        <label for="passRep">Ponovite lozinku</label>
        <input type="password" name="passRep" id="passRep">
        <span id="porukaPassRep" style="color:#c0392b; font-size:12px;"></span>
      </div>

      <div class="form-buttons">
        <button type="reset" class="btn btn-outline">Poništi</button>
        <button type="submit" class="btn" id="slanje">Registriraj se</button>
      </div>

    </form>
  <?php endif; ?>
</main>

<footer class="site-footer">
  <div class="footer-inner">
    <a href="index.php" class="logo footer-logo">HR<span>vijesti</span><em>:</em></a>
    <p class="footer-copy">Copyright &copy; HRvijesti d.o.o. Sva prava pridržana.</p>
  </div>
</footer>

<script>
document.getElementById('slanje').addEventListener('click', function(event) {
  var valid = true;

  function validate(fieldId, msgId, cond) {
    var el = document.getElementById(fieldId);
    var msg = document.getElementById(msgId);
    if (cond) {
      el.style.borderColor = 'red';
      msg.textContent = 'Polje je obavezno!';
      valid = false;
    } else {
      el.style.borderColor = '';
      msg.textContent = '';
    }
  }

  validate('ime', 'porukaIme', document.getElementById('ime').value.trim().length === 0);
  validate('prezime', 'porukaPrezime', document.getElementById('prezime').value.trim().length === 0);
  validate('username', 'porukaUsername', document.getElementById('username').value.trim().length === 0);

  var pass = document.getElementById('pass').value;
  var passRep = document.getElementById('passRep').value;
  if (pass.length === 0 || pass !== passRep) {
    document.getElementById('pass').style.borderColor = 'red';
    document.getElementById('passRep').style.borderColor = 'red';
    document.getElementById('porukaPass').textContent = 'Lozinke nisu iste!';
    document.getElementById('porukaPassRep').textContent = 'Lozinke nisu iste!';
    valid = false;
  } else {
    document.getElementById('pass').style.borderColor = '';
    document.getElementById('passRep').style.borderColor = '';
    document.getElementById('porukaPass').textContent = '';
    document.getElementById('porukaPassRep').textContent = '';
  }

  if (!valid) event.preventDefault();
});
</script>

</body>
</html>
