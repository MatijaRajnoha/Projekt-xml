<?php
// kategorija.php — Prikaz vijesti po kategoriji
include 'connect.php';
define('UPLPATH', 'img/');

$kategorija = isset($_GET['cat']) ? mysqli_real_escape_string($dbc, $_GET['cat']) : 'politika';
$naslov_kategorije = ucfirst($kategorija);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $naslov_kategorije; ?> — HRvijesti</title>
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
      <a href="kategorija.php?cat=politika" class="nav-link <?php echo $kategorija==='politika'?'active':''; ?>">politika</a>
      <a href="kategorija.php?cat=kultura" class="nav-link <?php echo $kategorija==='kultura'?'active':''; ?>">kultura</a>
      <a href="kategorija.php?cat=sport" class="nav-link <?php echo $kategorija==='sport'?'active':''; ?>">sport</a>
      <a href="administracija.php" class="nav-link">administracija</a>
    </nav>
  </div>
</header>

<main class="category-page">

  <h1 class="category-page-title"><?php echo $naslov_kategorije; ?></h1>

  <div class="articles-row three-col">
  <?php
  $query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija='$kategorija'";
  $result = mysqli_query($dbc, $query);
  while ($row = mysqli_fetch_array($result)) {
      echo '<article class="article-card">';
      echo '<a href="clanak.php?id=' . $row['id'] . '">';
      echo '<div class="card-img"><img src="' . UPLPATH . htmlspecialchars($row['slika']) . '" alt="' . htmlspecialchars($row['naslov']) . '"></div>';
      echo '<div class="card-body">';
      echo '<p class="card-text">' . htmlspecialchars($row['naslov']) . '</p>';
      echo '</div></a></article>';
  }
  ?>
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
