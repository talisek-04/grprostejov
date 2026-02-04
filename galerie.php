<?php
// Load data from JSON
$site_data = json_decode(file_get_contents('data/site_data.json'), true);
if (!$site_data) { $site_data = ['gallery_categories' => []]; }
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
    <title>Fotogalerie - Výběr Kategorií | Golf Resort Prostějov</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        <!-- Updated Hero Section with specific image and carousel style -->
        <section class="gallery-hero" style="background-image: url('images/nahled3.jpeg');">
            <div class="container slide-caption">
                <h1>Fotogalerie</h1>
                <p>Nahlédněte do našeho resortu skrze fotografie.</p>
            </div>
        </section>

        <section id="kategorie" class="gallery-categories-section">
            <div class="container">
                <h2 class="section-title">Vyberte si složku s fotkami</h2>
                
                <div class="categories-grid">
                    <?php if(!empty($site_data['gallery_categories'])): ?>
                        <?php foreach($site_data['gallery_categories'] as $cat): ?>
                            <a href="galerie_detail.php?id=<?= $cat['id'] ?>" class="category-card" style="background-image: url('<?= $cat['cover_image'] ?>');">
                                <div class="card-overlay">
                                    <h3><?= htmlspecialchars($cat['title']) ?></h3>
                                    <p><?= htmlspecialchars($cat['desc']) ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align:center; width:100%;">Zatím nebyly vytvořeny žádné galerie.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="partneri" class="partners-section bg-light">
            <div class="container">
                <h2>Naši Partneři</h2>
                <div class="partner-logos">
                    <img src="images/nsa.png" alt="Národní sportovní agentura">
                    <img src="images/prostejov.png" alt="Statutární město Prostějov">
                    <img src="images/olkraj.jpg" alt="Olomoucký kraj">
                </div>
            </div>
        </section>
        
        <section id="kontakt" class="contact-section">
            <div class="container">             
                <div class="contact-grid three-columns"> 
                    <div class="contact-box contact-reception">
                        <h3>Provozní doby areálu</h3>
                        <h4>Provozní doba Venku:</h4>
                        <p>Duben - Říjen (podle počasí)</p>
                        <h4>Provozní doba Indoor:</h4>
                        <p>Listopad - Březen</p>
                        <p>8:00 - 22:00</p>
                        <p class="contact-detail">Telefon: +420 777 115 685</p>
                        <a href="tel:+420777115685" class="box-cta-button">Zavolejte nám</a>
                    </div>
                    
                    <div class="contact-box social-media-box">
                        <h3>Sledujte nás</h3>
                        <p>Novinky, akce a turnaje najdete na našich sítích.</p>
                        
                        <div class="social-links-new">
                            <a href="https://www.facebook.com/GolfResortProstejov" target="_blank" class="social-btn facebook-btn">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://www.instagram.com/golfresortprostejov/" target="_blank" class="social-btn instagram-btn">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                        </div>
                    </div>
                    
                    <div class="contact-box contact-manager">
                        <h3>Manažerka Klubu</h3>
                        <p>Petra Vrbická</p>
                        <p class="contact-detail">Telefon: +420 777 115 685</p>
                        <p class="contact-detail">Email: info@golfprostejov.cz</p>
                        <a href="mailto:manager@golfprostejov.cz" class="box-cta-button">Napište manažerce</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <span id="current-year"></span> Golf Prostějov | Vytvořeno M&M Sited.</p>
        </div>
    </footer>

    <script src="script.js"></script>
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