<?php
$site_data = json_decode(file_get_contents('data/site_data.json'), true);
$current_cat_id = $_GET['id'] ?? '';
$current_cat = null;

// Find the category data
foreach($site_data['gallery_categories'] as $cat) {
    if ($cat['id'] === $current_cat_id) {
        $current_cat = $cat;
        break;
    }
}

// Redirect if not found
if (!$current_cat) { header("Location: galerie.php"); exit; }
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie: <?= $current_cat['title'] ?> | Golf Resort</title>
    <link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
    <!-- Simple Lightbox for viewing images -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo-placeholder">
            <img src="images/Golf-Resort-Prostejov.png" alt="Logo Golf Prostějov" class="logo-img">
            <span class="logo-text">GOLF RESORT PROSTĚJOV</span>
        </a>
        
        <nav class="nav">
            <a href="index.php">Domů</a>
            <a href="index.php#kostelec">Driving Range</a>
            <a href="index.php#indoor">Indoor Golf</a>
            <a href="index.php#ceny">Ceník</a>
            <a href="index.php#treneri">Trenéři</a>
            <a href="galerie.php">Galerie</a>
            <a href="blog.php">Blog</a>
            <a href="https://eshop.golfprostejov.cz" target="_blank">E-shop</a>
            <a href="prihlaska.php" class="highlight">Online Přihláška</a>
            <a href="#kontakt">Kontakt</a>
        </nav>
    </div>
</header>

<div class="more-menu-overlay" id="mobileMenu">
    <div class="close-more-menu" onclick="toggleMenu()">×</div>
    <div class="mobile-menu-links">
        <a href="index.php">Domů</a>
        <a href="index.php#kostelec">Driving Range</a>
        <a href="index.php#indoor">Indoor Golf</a>
        <a href="index.php#ceny">Ceník služeb</a>
        <a href="galerie.php">Galerie</a>
        <a href="blog.php">Blog</a>
        <a href="https://eshop.golfprostejov.cz">E-shop</a>
        <a href="prihlaska.php" class="highlight-mobile">Online Přihláška</a>
        <a href="#kontakt">Kontakt</a>
    </div>
</div>


    <main>
        <section class="gallery-hero" style="background-image: url('<?= $current_cat['cover_image'] ?>');">
            <div class="container">
                <h1><?= $current_cat['title'] ?></h1>
                <p><?= $current_cat['desc'] ?></p>
            </div>
        </section>

        <section class="gallery-section">
            <div class="container">
                <div class="photo-grid">
                    <?php if(!empty($current_cat['images'])): ?>
                        <?php foreach($current_cat['images'] as $img): ?>
                            <a href="<?= $img ?>" data-lightbox="gallery-set">
                                <div class="gallery-photo" style="background-image: url('<?= $img ?>');"></div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>V této galerii zatím nejsou žádné fotografie.</p>
                    <?php endif; ?>
                </div>
                <br>
                <center><a href="galerie.php" class="secondary-button">Zpět na výběr kategorií</a></center>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container"><p>&copy; Golf Prostějov</p></div>
    </footer>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.min.js"></script>
    <script>
function toggleMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('active');
    // Volitelně zamezíme scrollování stránky, když je menu otevřené
    document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : 'auto';
}

// Zavření menu po kliknutí na odkaz
document.querySelectorAll('#mobileMenu a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.remove('active');
        document.body.style.overflow = 'auto';
    });
});
</script>
</body>
</html>