<?php
// --- LOGIKA ODESLÁNÍ FORMULÁŘE ---
$submitted = false;
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ochrana proti robotům (Honeypot)
    // Pokud je toto skryté pole vyplněno, jde o bota.
    if (!empty($_POST['website'])) {
        die("Spam detekován.");
    }

    // 2. Příprava dat
    $parent_name = htmlspecialchars($_POST['parent_name']);
    $parent_surname = htmlspecialchars($_POST['parent_surname']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $child_name = htmlspecialchars($_POST['child_name']);
    $child_surname = htmlspecialchars($_POST['child_surname']);
    $child_age = htmlspecialchars($_POST['child_age']);

    // 3. E-mailová konfigurace
    $to = "talmichpv@gmail.com"; // <--- ZDE DOPLŇTE SVŮJ EMAIL
    $subject = "Nová přihláška na dětský trénink - $child_name $child_surname";
    
    $message = "
    Nová přihláška z webu:
    
    ÚDAJE RODIČE:
    Jméno: $parent_name $parent_surname
    Telefon: $phone
    Email: $email
    
    ÚDAJE DÍTĚTE:
    Jméno: $child_name $child_surname
    Věk: $child_age let
    ";

    $headers = "From: " . get_current_user() . "@" . $_SERVER['HTTP_HOST'] . "\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // 4. Odeslání
    if (mail($to, $subject, $message, $headers)) {
        $submitted = true;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
    <title>Přihláška na tréninky | Golf Resort Prostějov</title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <style>
        /* Specifické styly pro formulář a časovou osu */
        .form-section { padding: 80px 0; background: #e0f2f1; }
        .form-container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .form-group { display: flex; flex-direction: column; text-align: left; }
        .form-group label { font-weight: 600; margin-bottom: 8px; color: #004d40; }
        .form-group input { padding: 12px; border: 1px solid #e0f2f1; border-radius: 5px; font-family: inherit; }
        
        .full-width { grid-column: span 2; }

        /* Časová osa (Range Slider) */
        .age-slider-container { margin: 40px 0; position: relative; }
        .age-label { display: flex; justify-content: space-between; margin-top: 10px; color: #666; font-size: 0.9em; }
        input[type=range] { width: 100%; cursor: pointer; accent-color: #4caf50; }
        .current-age-display { font-size: 2em; font-weight: 700; color: #4caf50; margin-bottom: 10px; }

        /* Honeypot - skryté pole pro roboty */
        .hp { display: none; }

        /* Úspěšná tabulka */
        .success-box { text-align: center; padding: 40px; border: 2px solid #4caf50; border-radius: 15px; background: #f9fff9; }
        .success-box i { font-size: 4em; color: #4caf50; margin-bottom: 20px; }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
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
        <section class="gallery-hero" style="background-image: url('images/nahled3a.jpg'); background-position: center 40%;">
            <div class="container slide-caption">
                <h1>Dětské tréninky: Golf, který děti baví</h1>
                <p>Objevte hravou formou svět golfu pro děti všech věkových kategorií.</p>
            </div>
        </section>

        <section class="form-section">
            <div class="container">
                <div class="form-container">
                    
                    <?php if ($submitted): ?>
                        <div class="success-box animate-fade-in">
                            <i class="fas fa-check-circle"></i>
                            <h2>Děkujeme za přihlášku!</h2>
                            <p>Údaje byly úspěšně odeslány. Budeme Vás v nejbližší době kontaktovat pro potvrzení termínu.</p>
                            <br>
                            <table class="training-schedule" style="margin-top: 20px;">
                                <thead><tr><th colspan="2">Shrnutí odeslaných údajů</th></tr></thead>
                                <tbody>
                                    <tr><td>Rodič:</td><td><?php echo "$parent_name $parent_surname"; ?></td></tr>
                                    <tr><td>Dítě:</td><td><?php echo "$child_name $child_surname ($child_age let)"; ?></td></tr>
                                    <tr><td>Kontakt:</td><td><?php echo "$email, $phone"; ?></td></tr>
                                </tbody>
                            </table>
                            <a href="index.php" class="secondary-button">Zpět na úvod</a>
                        </div>

                    <?php else: ?>
                        <h2 class="section-title">Online přihláška</h2>
                        <p style="margin-bottom: 30px; color: #666;">Vyplňte prosím následující formulář a my se Vám ozveme zpět.</p>
                        
                        <form action="prihlaska.php" method="POST" id="enrollment-form">
                            <input type="text" name="website" class="hp">

                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Jméno rodiče</label>
                                    <input type="text" name="parent_name" required placeholder="Jan">
                                </div>
                                <div class="form-group">
                                    <label>Příjmení rodiče</label>
                                    <input type="text" name="parent_surname" required placeholder="Novák">
                                </div>
                                <div class="form-group">
                                    <label>Telefonní číslo</label>
                                    <input type="tel" name="phone" required placeholder="+420 123 456 789">
                                </div>
                                <div class="form-group">
                                    <label>E-mail</label>
                                    <input type="email" name="email" required placeholder="email@seznam.cz">
                                </div>

                                <div class="form-group">
                                    <label>Jméno dítěte</label>
                                    <input type="text" name="child_name" required placeholder="Petr">
                                </div>
                                <div class="form-group">
                                    <label>Příjmení dítěte</label>
                                    <input type="text" name="child_surname" required placeholder="Novák">
                                </div>

                                <div class="form-group full-width">
                                    <label>Věk dítěte</label>
                                    <div class="age-slider-container">
                                        <div class="current-age-display"><span id="age-val">11</span> let</div>
                                        <input type="range" name="child_age" id="age-slider" min="4" max="18" value="11">
                                        <div class="age-label">
                                            <span>4 roky</span>
                                            <span>11 let</span>
                                            <span>18 let</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="cta-button" style="width: 100%;">Odeslat formulář přihlášky</button>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </section>

        <section id="mapa" class="map-section bg-light">
             <div class="container">
                <h2>Kde nás najdete</h2>
                <div class="map-grid">
                    <div class="map-box">
                        <h3>Golf Resort Kostelec</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2590.8405231749957!2d17.058640476967174!3d49.50640555488534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47125a30652dfc7f%3A0x34ee4da3700877ab!2sGolf%20Resort%20Prost%C4%9Bjov!5e0!3m2!1scs!2scz!4v1764675570611!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    <div class="map-box">
                        <h3>Indoor Golf Prostějov</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2592.8054092943034!2d17.102615176965518!3d49.469291357521406!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x471257486501ebeb%3A0x35abc1ceeef80fb0!2sIndoor%20Golf%20Prost%C4%9Bjov!5e0!3m2!1scs!2scz!4v1764675629143!5m2!1scs!2scz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </section>

        <section id="partneri" class="partners-section">
            <div class="container">
                <h2>Naši Partneři</h2>
                <div class="partner-logos">
                    <img src="images/nsa.png" alt="NSA">
                    <img src="images/prostejov.png" alt="Prostějov">
                    <img src="images/olkraj.jpg" alt="Olomoucký kraj">
                </div>
            </div>
        </section>

        <section id="kontakt" class="contact-section">
            <div class="container">
                <div class="contact-grid three-columns"> 
                    <div class="contact-box">
                        <h3>Provozní doby</h3>
                        <p>Telefon: +420 777 115 685</p>
                        <a href="tel:+420777115685" class="box-cta-buttonkon">Zavolejte nám</a>
                    </div>
                    <div class="contact-box">
                        <h3>Sledujte nás</h3>
                        <div class="social-links-new">
                            <a href="#" class="social-btn facebook-btn"><i class="fab fa-facebook-f"></i> Facebook</a>
                            <a href="#" class="social-btn instagram-btn"><i class="fab fa-instagram"></i> Instagram</a>
                        </div>
                    </div>
                    <div class="contact-box">
                        <h3>Manažerka Klubu</h3>
                        <p>Petra Vrbická</p>
                        <p>info@golfprostejov.cz</p>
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
        // Logika pro posuvník věku
        const slider = document.getElementById('age-slider');
        const output = document.getElementById('age-val');
        slider.oninput = function() {
            output.innerHTML = this.value;
        }
    </script>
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