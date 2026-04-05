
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
                <img src="images/images (11).jpeg" alt="Publicité 1">
                <div class="ad-content">
                    <h3 class="ad-title">Offre Spéciale -30%</h3>
                    <p class="ad-text">Profitez de notre promotion exceptionnelle cette semaine seulement !</p>
                    <button class="ad-button" onclick="window.location.href='#'">Découvrir</button>
                </div>
            </div>

            <div class="ad-item">
                <span class="ad-badge">Publicité</span>
                <img src="images/images (13).jpeg" alt="Publicité 2">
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




   <!-- Section Métiers avec slider pleine largeur -->
   <section class="section metiers" style="background-image: url('images/images (9).jpeg');">
  <div class="content" style="color: white;">
    <h3 style="color: white;">Trouver l'artisan qu'il vous faut.</h3>
    <h2 style="color: white;">Avec Artisan Malien</h2>
    <p style="color: white;">Création de meubles sur mesure avec des matériaux de qualité sélectionnés avec soin</p>
    <a href="#" class="btn">Découvrir</a>
  </div>
</section>



<!-- Section Découvrez leurs profils -->
<section class="section profiles">
    <div class="container">
        <h2 class="section-title">Découvrez leurs profils</h2>
        
        <div class="profiles-container">
            <!-- Colonne des catégories -->
            <div class="categories-column">
                <div class="categories-list">
                    <h2>Categories</h2>
                    <div class="category-item active" data-category="all">
                        <span class="category-name">Tous les profils</span>
                        <span class="profile-count">129</span>
                    </div>
                    <div class="category-item" data-category="coiffure">
                        <span class="category-name">Coiffure</span>
                        
                    </div>
                    <div class="category-item" data-category="commerce">
                        <span class="category-name">Commerce</span>
                        
                    </div>
                    <div class="category-item" data-category="ebenistes">
                        <span class="category-name">Ebénistes</span>
                        
                    </div>
                    <div class="category-item" data-category="electriciens">
                        <span class="category-name">Electriciens</span>
                        
                    </div>
                    <div class="category-item" data-category="maconnerie">
                        <span class="category-name">Maçonnerie</span>
                       
                    </div>
                    <div class="category-item" data-category="mecaniciens">
                        <span class="category-name">Mécaniciens</span>
                      
                    </div>
                    <div class="category-item" data-category="menuisier">
                        <span class="category-name">Menuisier</span>
                        
                    </div>
                    <div class="category-item" data-category="plombier">
                        <span class="category-name">Plombier</span>
                        
                    </div>
                    <div class="category-item" data-category="quincaillerie">
                        <span class="category-name">Quincaillerie</span>
                        
                    </div>
                    <div class="category-item" data-category="soudeur">
                        <span class="category-name">Soudeur</span>
                        
                    </div>
                    <div class="category-item" data-category="tailleur">
                        <span class="category-name">Tailleur</span>
                        
                    </div>
                    <div class="category-item" data-category="teinture">
                        <span class="category-name">Teinture</span>
                        
                    </div>
                    <div class="category-item" data-category="vitrerie">
                        <span class="category-name">Vitrerie</span>
                       
                    </div>
                </div>
            </div>
            
            <!-- Colonne d'affichage des profils -->
            <div class="profiles-column">
                <div class="profiles-grid">
                    <!-- Les profils seront chargés ici dynamiquement -->
                    <div class="no-profiles">Sélectionnez une catégorie pour afficher les profils</div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>

<script>

    //announcements-slider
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


    // Pagination + chargement AJAX des profils
    let currentPage = 1;
    const profilesPerPage = 6;
    let allProfiles = [];

    document.addEventListener('DOMContentLoaded', function () {
        const categoryItems = document.querySelectorAll('.category-item');

        categoryItems.forEach(item => {
            item.addEventListener('click', function () {
                categoryItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                const category = this.getAttribute('data-category');
                loadProfiles(category);
            });
        });

        function loadProfiles(category) {
            const profilesGrid = document.querySelector('.profiles-grid');
            profilesGrid.innerHTML = '<div class="no-profiles">Chargement des profils...</div>';

            fetch('load_profiles.php?category=' + category)
                .then(response => response.json())
                .then(data => {
                    allProfiles = data;
                    currentPage = 1;
                    renderProfiles();
                })
                .catch(() => {
                    profilesGrid.innerHTML = '<div class="no-profiles">Erreur lors du chargement des profils</div>';
                });
        }

        function renderProfiles() {
            const profilesGrid = document.querySelector('.profiles-grid');
            profilesGrid.innerHTML = '';

            if (allProfiles.length === 0) {
                profilesGrid.innerHTML = '<div class="no-profiles">Aucun profil trouvé pour cette catégorie</div>';
                return;
            }

            const start = (currentPage - 1) * profilesPerPage;
            const end = start + profilesPerPage;
            const visibleProfiles = allProfiles.slice(start, end);

            visibleProfiles.forEach(profile => {
                const profileCard = document.createElement('div');
                profileCard.classList.add('profile-card');

                profileCard.innerHTML = `
    <div class="profile-image-overlay" style="background-image: url('${profile.image}')">
        <div class="profile-info-box">
            <h4 class="profile-name">${profile.name}</h4>
            <span class="profile-category">${profile.category}</span>
            <div class="profile-location">
                <i class="fas fa-map-marker-alt"></i>
                <span>${profile.location}</span>
            </div>
            <div class="profile-rating">
                ${'★'.repeat(profile.rating)}${'☆'.repeat(5 - profile.rating)}
                <span>(${profile.reviews})</span>
            </div>
<a href="profiles.php?id=${profile.id}" class="profile-btn">Voir le profil</a>
        </div>
    </div>
`;



                profilesGrid.appendChild(profileCard);
            });

            renderPagination();
        }

        function renderPagination() {
            const totalPages = Math.ceil(allProfiles.length / profilesPerPage);
            let paginationContainer = document.querySelector('.pagination');

            if (!paginationContainer) {
                paginationContainer = document.createElement('div');
                paginationContainer.classList.add('pagination');
                document.querySelector('.profiles-column').appendChild(paginationContainer);
            }

            paginationContainer.innerHTML = '';

            // Prev
            const prev = document.createElement('button');
            prev.textContent = 'Prev';
            prev.disabled = currentPage === 1;
            prev.onclick = () => {
                currentPage--;
                renderProfiles();
            };
            paginationContainer.appendChild(prev);

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                if (i === currentPage) btn.classList.add('active');
                btn.onclick = () => {
                    currentPage = i;
                    renderProfiles();
                };
                paginationContainer.appendChild(btn);
            }

            // Next
            const next = document.createElement('button');
            next.textContent = 'Next';
            next.disabled = currentPage === totalPages;
            next.onclick = () => {
                currentPage++;
                renderProfiles();
            };
            paginationContainer.appendChild(next);
        }

        // Charger tous les profils au démarrage
        loadProfiles('all');
    });
</script>


<?php include 'footer.php'; ?>
</body>
</html>