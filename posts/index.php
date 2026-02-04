<?php
// 1. NAČTENÍ DAT (Cesta o úroveň výš do složky data)
$dataFile = '../data/site_data.json';
$data = json_decode(file_get_contents($dataFile), true);

// 2. ZÍSKÁNÍ SLUGU Z URL (To nám posílá .htaccess jako parametr s)
$requestedSlug = $_GET['s'] ?? '';

// 3. VYHLEDÁNÍ KONKRÉTNÍHO PŘÍSPĚVKU
$post = null;
if (!empty($data['blog_posts'])) {
    foreach ($data['blog_posts'] as $p) {
        if ($p['slug'] === $requestedSlug) {
            $post = $p;
            break;
        }
    }
}

// Pokud článek neexistuje, pošleme uživatele na hlavní blog
if (!$post) {
    header("Location: ../blog.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="../image/png" sizes="32x32" href="favicon.png">
    <title><?= htmlspecialchars($post['title']) ?> | Golf Resort Prostějov</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="header">
    <div class="container header-content">
        <a href="index.php" class="logo-placeholder">
            <img src="../images/Golf-Resort-Prostejov.png" alt="Logo Golf Prostějov" class="logo-img">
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
        <section class="gallery-hero" style="background-image: url('../<?= $post['image'] ?>');">
            <div class="container slide-caption">
                <h1><?= htmlspecialchars($post['title']) ?></h1>
                <p><i class="far fa-calendar-alt"></i> <?= $post['date'] ?></p>
            </div>
        </section>

        <section class="article-section" style="padding: 80px 0; background: white;">
            <div class="container" style="max-width: 900px;">
                <div class="teaser-box" style="border-left: 5px solid #4caf50; padding: 20px; background: #f9f9f9; margin-bottom: 40px; font-style: italic; font-size: 1.2em; color: #85998adc; border-radius: 0 10px 10px 0;">
                    <?= htmlspecialchars($post['teaser']) ?>
                </div>

                <div class="article-body" style="line-height: 1.8; font-size: 1.15em; color: #333; white-space: pre-wrap;">
                    <?= htmlspecialchars($post['text']) ?>
                </div>

                <div style="margin-top: 60px; text-align: center;">
                    <a href="../blog.php" class="secondary-button">← Zpět na všechny aktuality</a>
                </div>
            </div>
        </section>

        <section id="mapa" class="map-section">
             <div class="container">
                <h2>Kde nás najdete</h2>
                <div class="map-grid">
                    <div class="map-box">
                        <h3>Golf Resort Kostelec</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2590.8405231749957!2d17.058640476967174!3d49.50640555488534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47125a30652dfc7f%3A0x34ee4da3700877ab!2sGolf%20Resort%20Prost%C4%9Bjov!5e0!3m2!1scs!2scz!4v1764675570611!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="map-box">
                        <h3>Indoor Golf Prostějov</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2592.8054092943034!2d17.102615176965518!3d49.469291357521406!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x471257486501ebeb%3A0x35abc1ceeef80fb0!2sIndoor%20Golf%20Prost%C4%9Bjov!5e0!3m2!1scs!2scz!4v1764675629143!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>

        <section id="partneri" class="partners-section">
            <div class="container">
                <h2>Naši Partneři</h2>
                <div class="partner-logos">
                    <img src="../images/nsa.png" alt="NSA">
                    <img src="../images/prostejov.png" alt="Prostějov">
                    <img src="../images/olkraj.jpg" alt="Olomoucký kraj">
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
                        <p></p>
                        <p class="contact-detail">Telefon: +420 777 115 685</p>
                        <a href="tel:+420777115685" class="box-cta-buttonkon">Zavolejte nám</a>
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
                        <a href="mailto:manager@golfprostejov.cz" class="box-cta-buttonkon">Napište manažerce</a>
                    </div>
                    
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>© <?= date('Y') ?> Golf Prostějov | Vytvořili CubeSites.cz</p>
        </div>
    </footer>

    <script src="../script.js"></script>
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