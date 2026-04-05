$(document).ready(function() {
    // Gestion du clic sur le bouton "Voir plus"
    $('.btn-preview').on('click', function() {
        var productId = $(this).data('id');
        var product = <?php echo json_encode($products); ?>;
        
        if (product[productId]) {
            $('#previewProductTitle').text(product[productId].name);
            $('#previewProductPrice').text(product[productId].price.toFixed(2) + ' €');
            $('#previewProductDescription').text(product[productId].description);
            $('#previewProductArtisan').text(product[productId].artisan_name);
            $('#previewAddToCart').attr('href', '?action=ajouter&id=' + productId);
            
            // Ajouter les images au carousel
            var carouselInner = $('#previewProductCarousel');
            carouselInner.empty();
            
            if (product[productId].images && product[productId].images.length > 0) {
                product[productId].images.forEach(function(image, index) {
                    var activeClass = index === 0 ? 'active' : '';
                    carouselInner.append(
                        '<div class="carousel-item ' + activeClass + '">' +
                        '   <img src="' + image + '" class="d-block w-100" alt="' + product[productId].name + '">' +
                        '</div>'
                    );
                });
            } else {
                carouselInner.append(
                    '<div class="carousel-item active">' +
                    '   <img src="images/default-product.jpg" class="d-block w-100" alt="Image par défaut">' +
                    '</div>'
                );
            }
            
            $('#productPreviewModal').modal('show');
        }
    });

    // Animation pour les cartes de produits
    $('.card').hover(
        function() {
            $(this).find('.card-title').css('color', 'var(--primary-color)');
        },
        function() {
            $(this).find('.card-title').css('color', 'var(--secondary-color)');
        }
    );

    // Mise à jour dynamique du panier
    $('.quantity-input').on('change', function() {
        $(this).closest('form').submit();
    });

    // Notification d'ajout au panier
    $(document).on('click', 'a[href*="action=ajouter"]', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        
        $.get(url, function() {
            // Mettre à jour le compteur du panier
            var count = <?= $_SESSION['panier']['count'] ?? 0 ?>;
            $('.badge-panier').text(count + 1);
            
            // Afficher une notification
            var toast = $('<div class="toast" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; min-width: 250px;">' +
                '<div class="toast-header" style="background-color: var(--primary-color); color: white;">' +
                '<strong class="mr-auto">Panier</strong>' +
                '<button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close" style="color: white;">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>' +
                '<div class="toast-body" style="background-color: white; color: var(--secondary-color);">' +
                'Produit ajouté au panier !' +
                '</div>' +
                '</div>');
            
            $('body').append(toast);
            toast.toast({ delay: 3000 }).toast('show');
            
            // Redirection après un délai
            setTimeout(function() {
                window.location.href = url;
            }, 100);
        });
    });
});

   // voir header.php

// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');

    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        // Close menu when clicking on a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
            });
        });
    }
});


// repertoire.php

