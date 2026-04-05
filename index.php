<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
<?php include 'header.php'; ?>

<main class="main-content">
      <!-- Publicité intégrée sous forme de slider -->
<section class="ad-section">
    <div class="container">
        <div class="ad-slider">
            <button class="slider-nav prev" onclick="moveAdSlide(-1)">&#60;</button>

            <div class="ad-item active">
                <span class="ad-badge">Publicité</span>
                <img src="images/images (1).jpeg" alt="Publicité 1">
                <div class="ad-content">
                    <h3 class="ad-title">Offre Spéciale -30%</h3>
                    <p class="ad-text">Profitez de notre promotion exceptionnelle cette semaine seulement !</p>
                    <button class="ad-button" onclick="window.location.href='#'">Découvrir</button>
                </div>
            </div>

            <div class="ad-item">
                <span class="ad-badge">Publicité</span>
                <img src="images/images (10).jpeg" alt="Publicité 2">
                <div class="ad-content">
                    <h3 class="ad-title">Nouveaux Produits</h3>
                    <p class="ad-text">Découvrez notre nouvelle gamme de produits exclusifs</p>
                    <button class="ad-button" onclick="window.location.href='#'">Voir plus</button>
                </div>
            </div>

            <button class="slider-nav next" onclick="moveAdSlide(1)">&#62;</button>
        </div>
    </div>
</section>

 <!-- Section Métiers avec slider infini -->
<section class="section metiers">
    <div class="metiers-slider-container">
        <button class="slider-arrow arrow-left" aria-label="Précédent">
            <svg viewBox="0 0 24 24"><path d="M15.41 16.59L10.83 12l4.58-4.59L14 6l-6 6 6 6 1.41-1.41z"/></svg>
        </button>
        
        <div class="metiers-slider">
            <!-- Vos cartes métiers - peut en ajouter autant que nécessaire -->
            <div class="metier-card" style="background-image: url('images/images\ \(11\).jpeg');">
                <div class="content">
                    <h3>Menuisier</h3>
                    <p>Création de meubles sur mesure avec des matériaux de qualité sélectionnés avec soin</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
            <div class="metier-card" style="background-image: url('images/images\ \(12\).jpeg');">
                <div class="content">
                    <h3>Sculpteur</h3>
                    <p>Œuvres d'art uniques taillées dans divers matériaux pour embellir vos espaces</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
            <div class="metier-card" style="background-image: url('images/images\ \(13\).jpeg');">
                <div class="content">
                    <h3>Ébéniste</h3>
                    <p>Restauration et création de pièces en bois précieux pour les amateurs de belles choses</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
            <!-- Exemple avec 3 cartes supplémentaires -->
            <div class="metier-card" style="background-image: url('images/images\ \(1\).jpeg');">
                <div class="content">
                    <h3>Designer</h3>
                    <p>Conception de meubles modernes avec des lignes épurées et des finitions impeccables</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
            <div class="metier-card" style="background-image: url('images/images\ \(2\).jpeg');">
                <div class="content">
                    <h3>Restaurateur</h3>
                    <p>Redonne vie aux meubles anciens avec des techniques traditionnelles</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
            <div class="metier-card" style="background-image: url('images/images\ \(3\).jpeg');">
                <div class="content">
                    <h3>Tourneur sur bois</h3>
                    <p>Création de pièces cylindriques et de formes variées sur tour à bois</p>
                    <a href="#" class="btn">Découvrir</a>
                </div>
                <div class="card-overlay"></div>
            </div>
        </div>
        
        <button class="slider-arrow arrow-right" aria-label="Suivant">
            <svg viewBox="0 0 24 24"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg>
        </button>
        
        <div class="slider-dots">
            <!-- Les points seront générés par le JS -->
        </div>
    </div>
</section>




<!-- Section Objectif améliorée avec animation -->
<section class="section objective">
    <div class="container">
        <h2 class="section-title">Notre Objectif</h2>
        <div class="objective-content">
            <div class="objective-text">
                <p class="animated-text">L'objectif de Artisan Malien est de mettre en place un répertoire recensant les artisans au Mali. La plateforme contribue à leur épanouissement économique, mais aussi à réduire les risques liés au marché. Parce qu'en réalité, certains artisans peuvent rester des mois sans avoir un seul marché alors que le potentiel existe.</p>
            </div>
            <div class="objective-images">
                <!-- Première image avec superposition -->
                <div class="image-stack">
                    <div class="flip-card top-image">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img class="stacked-img" src="images/images (4).jpeg" alt="Artisan 1">
                                <p class="flip-text">Artisanat traditionnel</p>
                            </div>
                            <div class="flip-card-back">
                                <p>Savoir-faire ancestral</p>
                                <p>Techniques uniques</p>
                                <p>Qualité exceptionnelle</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flip-card bottom-image">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img class="stacked-img" src="images/images (5).jpeg" alt="Artisan 2">
                                <p class="flip-text">Créations modernes</p>
                            </div>
                            <div class="flip-card-back">
                                <p>Innovation malienne</p>
                                <p>Design contemporain</p>
                                <p>Adaptation aux tendances</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

  <!-- Section des nouveaux artisans -->
<section class="section-artisans">
    <div class="container">
        <h2 class="titre-section">Ils nous ont rejoints récemment</h2>
        <div class="slider-artisans">
            <div class="carte-artisan">
                <img src="images/téléchargement (1).jpeg" alt="Artisan 1">
                <div class="contenu-artisan">
                    <h3>Amadou Keita</h3>
                    <p>Menuisier - Bamako</p>
                    <p class="date-inscription">Rejoint le 01 avril 2025</p>
                </div>
            </div>
            <div class="carte-artisan">
                <img src="images/téléchargement.jpeg" alt="Artisan 2">
                <div class="contenu-artisan">
                    <h3>Fatoumata Diallo</h3>
                    <p>Potière - Ségou</p>
                    <p class="date-inscription">Rejoint le 25 mars 2025</p>
                </div>
            </div>
            <div class="carte-artisan">
                <img src="images/images (6).jpeg" alt="Artisan 3">
                <div class="contenu-artisan">
                    <h3>Fatoumata Diallo</h3>
                    <p>Potière - Ségou</p>
                    <p class="date-inscription">Rejoint le 10 mars 2025</p>
                </div>
            </div>
        </div>
    </div>
</section>



    <!-- Section À Propos des Artisans améliorée -->
    <section class="section about-artisans">
        <div class="container">
            <h2 class="section-title">À Propos des Artisans</h2>
            <div class="about-slider-container">
                <button class="about-arrow about-arrow-left">&#11164;</button>
                <div class="about-slider">
                    <div class="about-card">
                        <div class="about-img-container">
                            <img src="images/images (6).jpeg" alt="À propos 1">
                        </div>
                        <h2>Menuisier</h2>
                        <p>Découvrez les techniques traditionnelles maliennes</p>
                        <p>Un savoir-faire transmis de génération en génération</p>
                        <p>Des créations uniques et personnalisées</p>
                        <div class="about-date">15 Mars 2023</div>
                        
                    </div>
                    <div class="about-card">
                        <div class="about-img-container">
                            <img src="images/moi.png" alt="À propos 1">
                        </div>
                        <h2>Menuisier</h2>
                        <p>Découvrez les techniques traditionnelles maliennes</p>
                        <p>Un savoir-faire transmis de génération en génération</p>
                        <p>Des créations uniques et personnalisées</p>
                        <div class="about-date">15 Mars 2023</div>
                        
                    </div>
                    <div class="about-card">
                        <div class="about-img-container">
                            <img src="images/images (7).jpeg" alt="À propos 1">
                        </div>
                        <h2>Menuisier</h2>
                        <p>Découvrez les techniques traditionnelles maliennes</p>
                        <p>Un savoir-faire transmis de génération en génération</p>
                        <p>Des créations uniques et personnalisées</p>
                        <div class="about-date">15 Mars 2023</div>
                        
                    </div>
                    <div class="about-card">
                        <div class="about-img-container">
                            <img src="images/images (8).jpeg" alt="À propos 1">
                        </div>
                        <h2>Menuisier</h2>
                        <p>Découvrez les techniques traditionnelles maliennes</p>
                        <p>Un savoir-faire transmis de génération en génération</p>
                        <p>Des créations uniques et personnalisées</p>
                        <div class="about-date">15 Mars 2023</div>
                        
                    </div>
                    <div class="about-card">
                        <div class="about-img-container">
                            <img src="images/images (9).jpeg" alt="À propos 2">
                        </div>
                        <h2>Electricien</h2>
                        <p>Installations électriques sécurisées</p>
                        <p>Maintenance préventive et corrective</p>
                        <p>Solutions énergétiques innovantes</p>
                        <div class="about-date">22 Avril 2023</div>
                    </div>
                </div>
                <button class="about-arrow about-arrow-right">&#11166;</button>
            </div>
        </div>
    </section>

    <!-- Section Trouvez votre Artisan améliorée -->
    <section class="section find-artisan">
    <div class="container">
        <h2 class="section-title">Trouvez votre artisan pour vos travaux</h2>
        <div class="artisan-container">
    
        <div class="card1 artisan-card" style="background-image: url('images/images.jpeg'); background-size: cover; background-position: center;">
    <h3>Recherche par métier</h3>
    <p>Trouvez l'artisan idéal pour votre projet</p>
    <a href="#">Voir les métiers →</a>
</div>
            
<div class="card2 artisan-card" style="background-image: url('images/images\ \(10\).jpeg'); background-size: cover; background-position: center;">
                <h3>Recherche par localité</h3>
                <p>Des artisans près de chez vous</p>
                <a href="#">Choisir une ville →</a>
            </div>
            
  <!-- Bouton central rond -->
<div class="round-button-container">
    <button class="round-button" id="openModal">+</button>
</div>

            
        <div class="card3 artisan-card" style="background-image: url('images/images\ \(13\).jpeg'); background-size: cover; background-position: center;">
                <h3>Avis vérifiés</h3>
                <p>Consultez les évaluations des clients</p>
                <a href="#">Lire les avis →</a>
            </div>
            
            <div class="card4 artisan-card" style="background-image: url('images/images\ \(3\).jpeg'); background-size: cover; background-position: center;">
            <h3>Travaux garantis</h3>
                <p>Des réalisations durables et assurées</p>
                <a href="#">En savoir plus →</a>
            </div>
            
        </div>
    </div>
</section>
</main>

<script>
   let currentAdSlide = 0;
    const adSlides = document.querySelectorAll('.ad-item');

    function moveAdSlide(step) {
        adSlides[currentAdSlide].classList.remove('active');
        currentAdSlide = (currentAdSlide + step + adSlides.length) % adSlides.length;
        adSlides[currentAdSlide].classList.add('active');
    }

    // Auto-rotate ads every 5 seconds
    setInterval(() => {
        moveAdSlide(1);
    }, 5000);

    // Slider pour les métiers
    document.addEventListener('DOMContentLoaded', function() {
    const slider = document.querySelector('.metiers-slider');
    const cards = document.querySelectorAll('.metier-card');
    const dotsContainer = document.querySelector('.slider-dots');
    const prevBtn = document.querySelector('.arrow-left');
    const nextBtn = document.querySelector('.arrow-right');
    
    let currentIndex = 0;
    const totalCards = cards.length;
    
    // Créer les points indicateurs
    function createDots() {
        dotsContainer.innerHTML = '';
        for (let i = 0; i < totalCards; i++) {
            const dot = document.createElement('button');
            dot.className = 'dot';
            dot.setAttribute('aria-label', `Afficher le slide ${i+1}`);
            if (i === currentIndex) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        }
    }
    
    // Mettre à jour les positions des cartes
    function updateCards() {
        cards.forEach((card, index) => {
            card.classList.remove('active', 'next', 'prev', 'far-prev', 'far-next');
            
            // Calculer la position relative par rapport à la carte active
            let position = index - currentIndex;
            
            // Gérer la boucle infinie
            if (position < -totalCards/2) position += totalCards;
            if (position > totalCards/2) position -= totalCards;
            
            // Appliquer les classes en fonction de la position
            if (position === 0) {
                card.classList.add('active');
            } else if (position === 1) {
                card.classList.add('next');
            } else if (position === -1) {
                card.classList.add('prev');
            } else if (position < -1) {
                card.classList.add('far-prev');
            } else if (position > 1) {
                card.classList.add('far-next');
            }
        });
        
        // Mettre à jour les points
        const dots = document.querySelectorAll('.slider-dots .dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    
    // Aller au slide suivant
    function goToNext() {
        currentIndex = (currentIndex + 1) % totalCards;
        updateCards();
    }
    
    // Aller au slide précédent
    function goToPrev() {
        currentIndex = (currentIndex - 1 + totalCards) % totalCards;
        updateCards();
    }
    
    // Aller à un slide spécifique
    function goToSlide(index) {
        currentIndex = index;
        updateCards();
    }
    
    // Navigation avec les flèches
    nextBtn.addEventListener('click', goToNext);
    prevBtn.addEventListener('click', goToPrev);
    
    // Navigation au clavier
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') goToNext();
        if (e.key === 'ArrowLeft') goToPrev();
    });
    
    // Auto-rotation
    let interval = setInterval(goToNext, 5000);
    
    // Pause au survol
    slider.addEventListener('mouseenter', () => {
        clearInterval(interval);
    });
    
    slider.addEventListener('mouseleave', () => {
        interval = setInterval(goToNext, 5000);
    });
    
    // Initialisation
    createDots();
    updateCards();
    
    // Swipe sur mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    slider.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, {passive: true});
    
    slider.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, {passive: true});
    
    function handleSwipe() {
        if (touchEndX < touchStartX - 50) {
            goToNext();
        }
        if (touchEndX > touchStartX + 50) {
            goToPrev();
        }
    }
});

// Slider pour À Propos
    const aboutSlider = document.querySelector('.about-slider');
    const aboutCards = document.querySelectorAll('.about-card');
    let currentAboutIndex = 0;

    function updateAboutSlider() {
        const cardWidth = aboutCards[0].offsetWidth + 32;
        aboutSlider.scrollTo({
            left: currentAboutIndex * cardWidth,
            behavior: 'smooth'
        });
    }

    document.querySelector('.about-arrow-left').addEventListener('click', () => {
        currentAboutIndex = Math.max(0, currentAboutIndex - 1);
        updateAboutSlider();
    });

    document.querySelector('.about-arrow-right').addEventListener('click', () => {
        currentAboutIndex = Math.min(aboutCards.length - 1, currentAboutIndex + 1);
        updateAboutSlider();
    });

    // Initialisation des autres sliders
    document.addEventListener("DOMContentLoaded", () => {
        if (slides.length > 0) {
            slides[0].classList.add('active');
        }
        
        initSliders('.artisans-slider');
    });

    function initSliders(selector) {
        const slider = document.querySelector(selector);
        if (slider) {
            slider.style.overflowX = 'auto';
            slider.style.scrollSnapType = 'x mandatory';
            slider.style.display = 'flex';
            
            const cards = slider.querySelectorAll('.artisan-card');
            cards.forEach(card => {
                card.style.minWidth = 'calc(50% - 1rem)';
                card.style.scrollSnapAlign = 'start';
            });
        }
    }
    


document.getElementById("openModal").addEventListener("click", function() {
        Swal.fire({
            title: 'Rechercher un artisan',
            html: `
                <div class="artisan-container" style="max-height: 400px; overflow-y: auto;">
                    <div class="artisan-card" style="background-image: url('images/images (7).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par métier</h3>
                        <p>Trouvez l'artisan idéal pour votre projet</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les métiers →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (5).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par localité</h3>
                        <p>Des artisans près de chez vous</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Choisir une ville →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (2).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par expérience</h3>
                        <p>Découvrez les artisans les plus expérimentés</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les experts →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (4).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par avis</h3>
                        <p>Consultez les avis et recommandations</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les avis →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (6).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par disponibilité</h3>
                        <p>Trouvez un artisan disponible immédiatement</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les disponibles →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (8).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par métier</h3>
                        <p>Trouvez l'artisan idéal pour votre projet</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les métiers →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images//images (11).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par localité</h3>
                        <p>Des artisans près de chez vous</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Choisir une ville →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (12).jpegg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par expérience</h3>
                        <p>Découvrez les artisans les plus expérimentés</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les experts →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (11).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par avis</h3>
                        <p>Consultez les avis et recommandations</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les avis →</a>
                    </div>
                    <div class="artisan-card" style="background-image: url('images/images (13).jpeg'); background-size: cover; background-position: center; padding: 20px; color: white; margin-bottom: 10px;">
                        <h3>Recherche par disponibilité</h3>
                        <p>Trouvez un artisan disponible immédiatement</p>
                        <a href="#" style="color: yellow; text-decoration: underline;">Voir les disponibles →</a>
                    </div>
                </div>
            `,
            showCloseButton: true,
            showConfirmButton: false,
            width: '1000px'
        });
    });

    document.querySelectorAll('.category-item').forEach(item => {
    item.addEventListener('click', () => {
        const category = item.dataset.category;
        fetch(`profils.php?category=${category}`)
            .then(response => response.text())
            .then(html => {
                document.querySelector('.profiles-grid').innerHTML = html;
            });
    });
});
</script>
<?php include 'footer.php'; ?>
</body>
</html>