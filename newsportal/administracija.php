<?php
// administracija.php — Admin panel s prijavom, CRUD i zaštitom od SQL injectiona
session_start();
if (isset($_GET['odjava'])) {
    session_destroy();
    header('Location: administracija.php');
    exit;
}
include 'connect.php';
define('UPLPATH', 'img/');

$msg = '';

// -------------------------
// Brisanje
// -------------------------
if (isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $query = "DELETE FROM vijesti WHERE id=$id";
    mysqli_query($dbc, $query);
}

// -------------------------
// Ažuriranje
// -------------------------
if (isset($_POST['update'])) {
    $picture  = $_FILES['pphoto']['name'];
    $title    = $_POST['title'];
    $about    = $_POST['about'];
    $content  = $_POST['content'];
    $category = $_POST['category'];
    $archive  = isset($_POST['archive']) ? 1 : 0;
    $id       = (int)$_POST['id'];

    if (!empty($picture)) {
        $target_dir = UPLPATH . $picture;
        move_uploaded_file($_FILES["pphoto"]["tmp_name"], $target_dir);
    }

    $query = "UPDATE vijesti SET naslov='$title', sazetak='$about', tekst='$content',
              slika='$picture', kategorija='$category', arhiva='$archive' WHERE id=$id";
    mysqli_query($dbc, $query);
}

// -------------------------
// Prijava s prepared statementom
// -------------------------
if (isset($_POST['prijava'])) {
    $prijavaImeKorisnika = $_POST['username'];
    $sql = "SELECT korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $prijavaImeKorisnika);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
    }
    mysqli_stmt_bind_result($stmt, $imeKorisnika, $lozinkaKorisnika, $levelKorisnika);
    mysqli_stmt_fetch($stmt);

    if (password_verify($_POST['lozinka'], $lozinkaKorisnika) && mysqli_stmt_num_rows($stmt) > 0) {
        $uspjesnaPrijava = true;
        $admin = ($levelKorisnika == 1);
        $_SESSION['username'] = $imeKorisnika;
        $_SESSION['level']    = $levelKorisnika;
    } else {
        $uspjesnaPrijava = false;
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administracija — HRvijesti</title>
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
      <a href="administracija.php" class="nav-link active">administracija</a>
    </nav>
  </div>
</header>

<main class="form-page" style="max-width: 1000px;">

<?php
// Prikaži admin panel ako je admin prijavljen
if (($uspjesnaPrijava == true && $admin == true) ||
    (isset($_SESSION['username']) && $_SESSION['level'] == 1)):
?>

  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:32px;">
    <h1 style="border:none; margin:0;">Upravljanje vijestima</h1>
    <div style="display:flex; gap:10px;">
      <a href="unos.html" class="btn">+ Nova vijest</a>
      <a href="?odjava=1" class="btn btn-outline">Odjava</a>
    </div>
  </div>

  <?php
  $query = "SELECT * FROM vijesti";
  $result = mysqli_query($dbc, $query);
  while ($row = mysqli_fetch_array($result)):
  ?>
  <form enctype="multipart/form-data" action="" method="POST" style="border:1px solid #edece8; padding:20px; margin-bottom:20px;">
    <div class="form-item">
      <label>Naslov vijesti</label>
      <input type="text" name="title" value="<?php echo htmlspecialchars($row['naslov']); ?>">
    </div>
    <div class="form-item">
      <label>Kratki sadržaj</label>
      <textarea name="about" rows="3"><?php echo htmlspecialchars($row['sazetak']); ?></textarea>
    </div>
    <div class="form-item">
      <label>Sadržaj vijesti</label>
      <textarea name="content" rows="5"><?php echo htmlspecialchars($row['tekst']); ?></textarea>
    </div>
    <div class="form-item">
      <label>Slika</label>
      <input type="file" name="pphoto">
      <?php if ($row['slika']): ?>
        <img src="<?php echo UPLPATH . htmlspecialchars($row['slika']); ?>" width="80" style="margin-top:6px;">
      <?php endif; ?>
    </div>
    <div class="form-item">
      <label>Kategorija</label>
      <select name="category">
        <option value="europa" <?php echo $row['kategorija']==='europa'?'selected':''; ?>>Europa</option>
        <option value="politika" <?php echo $row['kategorija']==='politika'?'selected':''; ?>>Politika</option>
        <option value="kultura" <?php echo $row['kategorija']==='kultura'?'selected':''; ?>>Kultura</option>
        <option value="sport" <?php echo $row['kategorija']==='sport'?'selected':''; ?>>Sport</option>
      </select>
    </div>
    <div class="form-item">
      <label>
        <input type="checkbox" name="archive" <?php echo $row['arhiva']?'checked':''; ?>>
        &nbsp;Arhiviraj vijest
      </label>
    </div>
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <div class="form-buttons">
      <button type="reset" class="btn btn-outline">Poništi</button>
      <button type="submit" name="update" class="btn">Izmijeni</button>
      <button type="submit" name="delete" class="btn btn-danger">Izbriši</button>
    </div>
  </form>
  <?php endwhile; ?>

<?php
// Prijavljen ali nije admin
elseif ($uspjesnaPrijava == true && $admin == false):
    echo '<p>Bok ' . htmlspecialchars($imeKorisnika) . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
elseif (isset($_SESSION['username']) && $_SESSION['level'] == 0):
    echo '<p>Bok ' . htmlspecialchars($_SESSION['username']) . '! Uspješno ste prijavljeni, ali niste administrator.</p>';
// Neuspješna prijava ili prvi posjet
elseif ($uspjesnaPrijava == false):
?>
  <h1>Prijava administratora</h1>
  <?php if (isset($uspjesnaPrijava) && $uspjesnaPrijava === false): ?>
    <p style="color:#c0392b; margin-bottom:16px;">Neispravno korisničko ime ili lozinka. <a href="registracija.php">Registrirajte se</a></p>
  <?php endif; ?>

  <form action="" method="POST" name="prijava">
    <div class="form-item">
      <label for="username">Korisničko ime</label>
      <input type="text" name="username" id="username">
    </div>
    <div class="form-item">
      <label for="lozinka">Lozinka</label>
      <input type="password" name="lozinka" id="lozinka">
    </div>
    <div class="form-buttons">
      <button type="submit" name="prijava" class="btn">Prijavi se</button>
    </div>
  </form>
  <p style="margin-top:16px; font-size:13px;">Nemate račun? <a href="registracija.php" style="color:#c0392b;">Registrirajte se</a></p>
<?php else: ?>
  <h1>Prijava administratora</h1>
  <form action="" method="POST" name="prijava">
    <div class="form-item">
      <label>Korisničko ime</label>
      <input type="text" name="username">
    </div>
    <div class="form-item">
      <label>Lozinka</label>
      <input type="password" name="lozinka">
    </div>
    <div class="form-buttons">
      <button type="submit" name="prijava" class="btn">Prijavi se</button>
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

<?php mysqli_close($dbc); ?>
</body>
</html>
