<?php
// clanak.php — Prikaz pojedinog članka iz baze
include 'connect.php';
define('UPLPATH', 'img/');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM vijesti WHERE id = $id AND arhiva = 0";
$result = mysqli_query($dbc, $query);
$row = mysqli_fetch_array($result);

if (!$row) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($row['naslov']); ?> — HRvijesti</title>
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

<main class="article-page">

  <div class="article-header">
    <span class="article-category"><?php echo htmlspecialchars($row['kategorija']); ?></span>
    <h1 class="article-title"><?php echo htmlspecialchars($row['naslov']); ?></h1>
    <div class="article-meta">
      <span>AUTOR:</span>
      <span>OBJAVLJENO: <span><?php echo htmlspecialchars($row['datum']); ?></span></span>
    </div>
  </div>

  <div class="article-hero">
    <img src="<?php echo UPLPATH . htmlspecialchars($row['slika']); ?>" alt="<?php echo htmlspecialchars($row['naslov']); ?>">
  </div>

  <div class="article-body">
    <p class="article-summary"><i><?php echo nl2br(htmlspecialchars($row['sazetak'])); ?></i></p>
    <div class="article-content">
      <p><?php echo nl2br(htmlspecialchars($row['tekst'])); ?></p>
    </div>
  </div>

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
