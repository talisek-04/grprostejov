<?php
// Load data
$json_data = file_get_contents('data/site_data.json');
$site_data = json_decode($json_data, true);
if (!$site_data) { $site_data = ['trainers' => [], 'prices' => []]; }
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golf Resort Prostějov</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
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
        <section id="uvod" class="carousel-section">
            <div class="carousel-container">
                <div class="carousel-track">
                    <div class="carousel-slide slide-1">
                        <div class="slide-caption">
                            <h1>Přijďte si odpálit na driving u Prostějova</h1>
                            <p>Moderní tréninkové zázemí otevřené pro začátečníky i zkušené golfisty.</p>
                            <a href="#ceny" class="cta-button">Zobrazit Ceník</a>
                        </div>
                    </div>
                    <div class="carousel-slide slide-2">
                         <div class="slide-caption">
                            <h1>Indoor: Trénujte s námi i v zimě</h1>
                            <p>Špičkový simulátor i další tréninkové plochy</p>
                            <a href="https://eshop.golfprostejov.cz/?lang=cs#indoor-golf" class="cta-button">Rezervovat Simulátor</a>
                        </div>
                    </div>
                    
                    <div class="carousel-slide slide-3">
                         <div class="slide-caption">
                            <h1>Dětské tréninky: Golf, který děti baví</h1>
                            <p>Objevte hravou formou svět golfu pro děti všech věkových kategorií.</p>
                            <a href="#treninky" class="cta-button">Nabídka dětských tréninků</a>
                        </div>
                    </div>
                
                    <div class="carousel-slide slide-4">
                         <div class="slide-caption">
                            <h1>Nové členství 2026.</h1>
                            <p>Objevte výhody a staňte se součástí našeho klubu.</p>
                            <a href="#ceny" class="cta-button">Členské Poplatky</a>
                        </div>
                    </div>
                </div>
                <button class="carousel-nav-btn prev">‹</button>
                <button class="carousel-nav-btn next">›</button>
            </div>
        </section>

        <section id="kostelec" class="resort-section bg-light">
            <div class="container resort-grid">
                <div class="text-content">
                    <h2>Golf Resort Prostějov </h2>
                    <p>Golf Resort Prostějov nabízí skvělé podmínky pro trénink všech herních dovedností.
                    	<br> Na 250 m dlouhém driving range si perfektně procvičíte dlouhé odpaly. K dispozici je 10 odpalovacích rohoží a travnaté odpaliště, obě místa jsou vybavena stojany na bag.
                    	<br>Pro zlepšení krátké hry můžete využít chipping green se čtyřmi jamkami a přilehlým bunkerem. Tréninkové zázemí doplňuje prostorný putting green, který je ideální pro nácvik patování.</p>
                    <a href="#mapa" class="secondary-button">Ukázat na mapě</a>
                </div>
                <div class="image-wrapper">
                    <img src="images/fotka1.jpeg" alt="Golf Resort Prostějov" class="img-responsive">
                </div>
            </div>
        </section>

        <section id="indoor" class="resort-section">
            <div class="container resort-grid reversed">
                 <div class="text-content">
                    <h2>Indoor Golf Prostějov</h2>
                    <p>Golfová sezóna u nás nekončí ani v zimě. Náš indoor je vybaven novým moderním simulátorem <b> FullSwing ION3</b>, který detailně zachytí každý váš švih. K zapůjčení nabízíme také <b>měřicí zařízení Garmin R10</b>, k dispozici jsou dvě odpalovací podložky a <b>putting green</b> pro trénink krátké hry i patování.</p>
                     <a href="https://eshop.golfprostejov.cz/?lang=cs#indoor-golf" class="secondary-button">Ceník Indooru</a>
                </div> 
                <div class="image-wrapper">
                    <img src="images/simulator.jpeg" alt="Indoor simulátor Prostějov" class="img-responsive">
                </div>
               
            </div>
        </section>

        <section id="ceny" class="pricing-section bg-light">
            <div class="container">
                <h2>Členské poplatky a ceník</h2>
                <div class="pricing-grid">
                    
                    <div class="pricing-card">
                        <h3>Členství a Roční Poplatky 2026</h3>
                        <!-- Dynamic PHP Prices -->
                        <table>
                            <tr><th>Typ členství</th><th>Cena (roční)</th></tr>
                            <tr><td>Plné členství</td><td><?= $site_data['prices']['full_membership'] ?? '3500' ?> Kč</td></tr>
                            <tr><td>Studentské členství</td><td><?= $site_data['prices']['student_membership'] ?? '1800' ?> Kč</td></tr>
                            <tr><td>Juniorské členství</td><td><?= $site_data['prices']['junior_membership'] ?? '1500' ?> Kč</td></tr>
                            <tr><td>Seniorské členství</td><td><?= $site_data['prices']['senior_membership'] ?? '2300' ?> Kč</td></tr>
                        </table>
                        <a href="https://eshop.golfprostejov.cz/#clenstvi" class="cta-button small">Zakoupit Členství</a>
                    </div>
                    
                    <div class="pricing-card primary-card">
                         <h3>Ceník Indoor 2025/2026</h3>
                        <table>
                            <tr><th>Služba</th><th>Cena</th></tr>
                            <tr><td>Celosezónní vstup</td><td>2500 Kč</td></tr>
                            <tr><td>Měsíční vstup</td><td>700 Kč</td></tr>
                            <tr><td>Tréninková plocha <br>(Celodenní vstup)</td><td>250 Kč</td></tr>
                        	<tr><td>Permanentka 10h simulátoru</td><td>2250 Kč</td></tr>
                        	<tr><td>Simulátor 1h</td><td>250 Kč (300 Kč)</td></tr>
                        </table>
                        <a href="https://rezervace.golfprostejov.cz/rezervace?rti=1" class="cta-button small">Rezervovat Termín</a>
                    </div>
                    
                    <div class="pricing-card">
                        <h3>Klubové balíčky</h3>
                        <table>
                            <tr><td>Permanentka 10h na simulátoru</td></tr>
                            <tr><td>5x 30min lekcí s trenérem</td></tr>
                            <tr><td>10+1 Košíků na driving range</td></tr>
                        </table>
                        <a href="https://eshop.golfprostejov.cz/" class="cta-button small">Prozkoumat další balíčky</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="blog-preview" class="section" style="padding: 80px 0;">
            <div class="container">
                <h2 class="text-center">Aktuality z našeho resortu</h2>
                <div class="contact-grid three-columns" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px;"> 
                    <?php 
                    $featuredIds = $site_data['featured_ids'] ?? [];
                    foreach ($featuredIds as $fId): 
                        $post = null;
                        foreach($site_data['blog_posts'] as $p) { if($p['id'] == $fId) { $post = $p; break; } }
                        if (!$post) continue;
                    ?>
                        <div class="blog-card" style="border: 1px solid #4caf50; border-radius: 15px; overflow: hidden; background: white; display: flex; flex-direction: column; transition: transform 0.3s;">
                            <div style="padding: 20px; text-align: left; flex-grow: 1;">
                                <h3 style="margin-bottom: 10px; font-size: 1.4em; color: #004d40;"><?= $post['title'] ?></h3>
                                <p style="color: #666; font-size: 0.95em; line-height: 1.5; margin-bottom: 20px;">
                                    <?= $post['teaser'] ?>
                                </p>
                            </div>
                            <div style="padding: 0 20px 20px 20px;">
                                <a href="posts/<?= $post['slug'] ?>" class="cta-button" style="width: 100%; text-align: center;">Číst více</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center" style="margin-top: 50px;">
                    <a href="blog.php" class="secondary-button">Zobrazit všechny příspěvky</a>
                </div>
            </div>
        </section>
                
        <section id="treninky" class="training-section">
            <div class="container">
                <h2>Dětské tréninky</h2>
                
                <div class="training-description">
                    <p>Přihlaste svoje děti na jeden z našich dětských tréninků. Dětem zapůjčíme golfové vybavení, naučíme je základy golfu a zajistíme tréninky plné pohybu a zábavy.</p>
                </div>

                <div class="training-table-wrapper">
                    <table class="training-schedule">
                        <thead>
                            <tr>
                                <th colspan="4">Termíny dětských tréninků</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Den</td>
                                <td>Čas</td>
                                <td>Skupina / Věk</td>
                                <td>Trenér</td>
                            </tr>
                            <tr>
                                <td>Pondělí</td>
                                <td>17:00 - 18:00</td>
                                <td>Začátečníci a Pokročilí 8-18 let</td>
                                <td>Tomáš Daul</td>
                            </tr>
                            <tr>
                                <td>Pondělí</td>
                                <td>18:00 - 19:00</td>
                                <td>Pokročilí, reprezentace 8-18 let</td>
                                <td>Tomáš Daul</td>
                            </tr>
                            <tr>
                                <td>Středa</td>
                                <td>17:00 - 18:00</td>
                                <td>Začátečníci a Pokročilí 8-18 let</td>
                                <td>Tomáš Daul</td>
                            </tr>
                            <tr>
                                <td>Středa</td>
                                <td>18:00 - 19:00</td>
                                <td>Začátečníci a Pokročilí 8-18 let</td>
                                <td>Tomáš Daul</td>
                            </tr>
                            <tr>
                                <td>Pátek</td>
                                <td>15:00-17:00</td>
                                <td>Dětská přípravka od 4 let</td>
                                <td>Michal Talanda</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <a href="prihlaska.php" class="cta-button">Přihlásit dítě na tréninky</a>
            </div>
        </section>
        
       <section id="treneri" class="trainers-section bg-light">
            <div class="container">
                <h2>Poznejte Naše Trenéry</h2>
                <!-- Dynamic PHP Trainers -->
                <div class="trainers-grid">
                    <?php if(!empty($site_data['trainers'])): ?>
                        <?php foreach($site_data['trainers'] as $trainer): ?>
                            <div class="trainer-card">
                                <div class="trainer-photo">
                                    <img src="<?= $trainer['image'] ?>" alt="<?= htmlspecialchars($trainer['name']) ?>" class="trainer-img">
                                </div>
                                <h3><?= htmlspecialchars($trainer['name']) ?></h3>
                                <p class="bio"><?= htmlspecialchars($trainer['bio']) ?></p>
                                <a href="#kontakt" class="secondary-button">Kontaktovat</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="width:100%; text-align:center;">Momentálně nejsou k dispozici žádné informace o trenérech.</p>
                    <?php endif; ?>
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
            <p>© <span id="current-year"></span> Golf Prostějov | Vytvořili CubeSites.cz</p>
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