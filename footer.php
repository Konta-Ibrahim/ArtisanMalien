<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisan Malien</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Votre contenu principal ici -->

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Artisan Malien</h3>
                    <p>Plateforme de mise en relation avec les artisans maliens pour promouvoir le savoir-faire local.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3>Localisation</h3>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3858.716748781336!2d-7.938806!3d12.5861171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xe51d379fcd4b19f%3A0xa16739db852428be!2sImmeuble%20Transit%2C%20Diabali%2C%20Bamako!5e0!3m2!1sfr!2sml!4v1620000000000!5m2!1sfr!2sml"
                                width="100%" height="200" style="border:0; border-radius: var(--border-radius);" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <div class="footer-col">
                    <h3>Liens rapides</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="repertoire.php">Répertoire</a></li>
                        <li><a href="boutique.php">Boutique</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="login.php">Connexion</a></li>
                    </ul>
                </div>
            </div>
            <hr style="color:red;">

            <div class="footer-bottom">
                <p  style="color: white;">&copy; <?php echo date('Y'); ?> Artisan Malien. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Script pour les sliders
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser tous les sliders
            initSlider('.announcements-slider');
            initSlider('.metiers-slider');
            initSlider('.artisans-slider');
            initSlider('.about-slider');

            function initSlider(selector) {
                const slider = document.querySelector(selector);
                if (slider) {
                    let isDown = false;
                    let startX;
                    let scrollLeft;

                    slider.addEventListener('mousedown', (e) => {
                        isDown = true;
                        startX = e.pageX - slider.offsetLeft;
                        scrollLeft = slider.scrollLeft;
                    });

                    slider.addEventListener('mouseleave', () => {
                        isDown = false;
                    });

                    slider.addEventListener('mouseup', () => {
                        isDown = false;
                    });

                    slider.addEventListener('mousemove', (e) => {
                        if (!isDown) return;
                        e.preventDefault();
                        const x = e.pageX - slider.offsetLeft;
                        const walk = (x - startX) * 2;
                        slider.scrollLeft = scrollLeft - walk;
                    });

                    // Ajouter le défilement tactile pour mobile
                    slider.addEventListener('touchstart', (e) => {
                        isDown = true;
                        startX = e.touches[0].pageX - slider.offsetLeft;
                        scrollLeft = slider.scrollLeft;
                    });

                    slider.addEventListener('touchend', () => {
                        isDown = false;
                    });

                    slider.addEventListener('touchmove', (e) => {
                        if (!isDown) return;
                        const x = e.touches[0].pageX - slider.offsetLeft;
                        const walk = (x - startX) * 2;
                        slider.scrollLeft = scrollLeft - walk;
                    });
                }
            }
        });
    </script>
</body>
</html>