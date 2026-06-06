<?php
// skripta.php — Obrada podataka iz forme za unos vijesti
include 'connect.php';

define('UPLPATH', 'img/');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $picture  = $_FILES['pphoto']['name'];
    $title    = $_POST['title'];
    $about    = $_POST['about'];
    $content  = $_POST['content'];
    $category = $_POST['category'];
    $date     = date('d.m.Y.');
    $archive  = isset($_POST['archive']) ? 1 : 0;

    // Upload slike
    if (!empty($picture)) {
        $target_dir = UPLPATH . $picture;
        move_uploaded_file($_FILES["pphoto"]["tmp_name"], $target_dir);
    }

    // Unos u bazu
    $query = "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
              VALUES ('$date', '$title', '$about', '$content', '$picture', '$category', '$archive')";
    $result = mysqli_query($dbc, $query) or die('Greška pri unosu u bazu: ' . mysqli_error($dbc));

    mysqli_close($dbc);
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vijest unesena — HRvijesti</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Serif+4:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="logo-area">
      <a href="index.html" class="logo">HR<span>vijesti</span><em>:</em></a>
    </div>
    <nav class="main-nav">
      <a href="index.html" class="nav-link">početna</a>
      <a href="kategorija.html?cat=politika" class="nav-link">politika</a>
      <a href="kategorija.html?cat=kultura" class="nav-link">kultura</a>
      <a href="kategorija.html?cat=sport" class="nav-link">sport</a>
      <a href="administracija.php" class="nav-link">administracija</a>
    </nav>
  </div>
</header>

<main class="article-page">

  <div class="article-header">
    <span class="article-category"><?php echo htmlspecialchars($category); ?></span>
    <h1 class="article-title"><?php echo htmlspecialchars($title); ?></h1>
    <div class="article-meta">
      <span>AUTOR:</span>
      <span>OBJAVLJENO: <?php echo $date; ?></span>
    </div>
  </div>

  <?php if (!empty($picture)): ?>
  <div class="article-hero">
    <img src="<?php echo UPLPATH . htmlspecialchars($picture); ?>" alt="<?php echo htmlspecialchars($title); ?>">
  </div>
  <?php endif; ?>

  <div class="article-body">
    <p class="article-summary"><?php echo nl2br(htmlspecialchars($about)); ?></p>
    <div class="article-content">
      <p><?php echo nl2br(htmlspecialchars($content)); ?></p>
    </div>
  </div>

</main>

<footer class="site-footer">
  <div class="footer-inner">
    <a href="index.html" class="logo footer-logo">HR<span>vijesti</span><em>:</em></a>
    <p class="footer-copy">Copyright &copy; HRvijesti d.o.o. Sva prava pridržana.</p>
  </div>
</footer>

</body>
</html>
