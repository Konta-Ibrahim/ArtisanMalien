<?php
session_start();

// Initialisation du panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [
        'items' => [],
        'total' => 0,
        'count' => 0
    ];
}

// Configuration de la base de données
$db_host = '127.0.0.1:3306';
$db_name = 'artisans_db';
$db_user = 'root';
$db_pass = '';

// Tentative de connexion
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Vérifier la connexion
if (!$conn) {
    die("Échec de la connexion à la base de données: " . mysqli_connect_error());
}

// Définir le charset
mysqli_set_charset($conn, 'utf8mb4');

// Vérifier si un ID de produit est passé en paramètre
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: boutique.php");
    exit();
}

$product_id = (int)$_GET['id'];

// Récupérer les détails du produit
$query = "SELECT p.*, a.name as artisan_name, a.description as artisan_description, 
                 a.email as artisan_email, a.phone as artisan_phone, 
                 c.name as category_name, c.id as category_id
          FROM artisan_products p
          JOIN artisans a ON p.artisan_id = a.id
          JOIN categories c ON p.category_id = c.id
          WHERE p.id = $product_id AND p.is_available = 1";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: boutique.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Récupérer les images du produit
$images_query = "SELECT image_path FROM product_images WHERE product_id = $product_id";
$images_result = mysqli_query($conn, $images_query);
$product['images'] = [];
if ($images_result) {
    while ($image_row = mysqli_fetch_assoc($images_result)) {
        $product['images'][] = $image_row['image_path'];
    }
}

// Récupérer les produits similaires (même catégorie)
$similar_products = [];
$similar_query = "SELECT p.*, a.name as artisan_name 
                  FROM artisan_products p
                  JOIN artisans a ON p.artisan_id = a.id
                  WHERE p.category_id = {$product['category_id']} 
                  AND p.id != $product_id 
                  AND p.is_available = 1
                  ORDER BY RAND() LIMIT 4";

$similar_result = mysqli_query($conn, $similar_query);

if ($similar_result) {
    while ($row = mysqli_fetch_assoc($similar_result)) {
        // Récupérer les images pour chaque produit similaire
        $sim_images_query = "SELECT image_path FROM product_images WHERE product_id = {$row['id']}";
        $sim_images_result = mysqli_query($conn, $sim_images_query);
        $row['images'] = [];
        if ($sim_images_result) {
            while ($image_row = mysqli_fetch_assoc($sim_images_result)) {
                $row['images'][] = $image_row['image_path'];
            }
        }
        $similar_products[] = $row;
    }
}

// Gestion des actions du panier
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    switch ($action) {
        case 'ajouter':
            // Récupérer les infos du produit à ajouter
            $query = "SELECT p.*, a.name as artisan_name 
                      FROM artisan_products p
                      JOIN artisans a ON p.artisan_id = a.id
                      WHERE p.id = $id AND p.is_available = 1";
            $result = mysqli_query($conn, $query);
            
            if ($result && mysqli_num_rows($result)) {
                $product_to_add = mysqli_fetch_assoc($result);
                
                if (isset($_SESSION['panier']['items'][$id])) {
                    $_SESSION['panier']['items'][$id]['quantite']++;
                } else {
                    $_SESSION['panier']['items'][$id] = [
                        'produit' => $product_to_add,
                        'quantite' => 1
                    ];
                }
                updateCartTotal();
            }
            break;
    }

    header("Location: voirplus.php?id=$product_id");
    exit();
}

// Fonction pour mettre à jour le total du panier
function updateCartTotal() {
    $_SESSION['panier']['total'] = 0;
    $_SESSION['panier']['count'] = 0;
    
    foreach ($_SESSION['panier']['items'] as $item) {
        $_SESSION['panier']['total'] += $item['produit']['price'] * $item['quantite'];
        $_SESSION['panier']['count'] += $item['quantite'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?> | Boutique Artisanale</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <?php include 'header.php'; ?>
<br>
<br>
<br>

    <!-- En-tête du produit -->
    <div class="product-header">
        <!-- Dans la section produit -->
<div class="mb-4">
    <a href="boutique.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Retour à la boutique
    </a>
</div>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <?php if (!empty($product['images'])): ?>
                        <img id="mainImage" src="<?= $product['images'][0] ?>" class="main-img mb-3" alt="<?= $product['name'] ?>">
                        <div class="d-flex flex-wrap">
                            <?php foreach ($product['images'] as $index => $image): ?>
                                <img src="<?= $image ?>" class="thumbnail mr-2 mb-2 <?= $index === 0 ? 'active' : '' ?>" 
                                     onclick="changeMainImage('<?= $image ?>', this)" alt="Miniature <?= $index + 1 ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <img src="images/default-product.jpg" class="main-img" alt="Image par défaut">
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <h1 class="product-title"><?= $product['name'] ?></h1>
                    <div class="d-flex align-items-center mb-3">
                        <span class="product-price mr-3"><?= number_format($product['price'], 2) ?> €</span>
                        <span class="product-artisan">par <?= $product['artisan_name'] ?></span>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="font-weight-bold">Description</h5>
                        <p><?= nl2br($product['description']) ?></p>
                    </div>
                    
                    <?php if (!empty($product['materials'])): ?>
                    <div class="mb-4">
                        <h5 class="font-weight-bold">Matériaux utilisés</h5>
                        <p><?= nl2br($product['materials']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($product['dimensions'])): ?>
                    <div class="mb-4">
                        <h5 class="font-weight-bold">Dimensions</h5>
                        <p><?= $product['dimensions'] ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex align-items-center">
                        <form class="form-inline mr-3">
                            <input type="number" class="form-control quantity-input mr-2" value="1" min="1" id="productQuantity">
                        </form>
                        <a href="?action=ajouter&id=<?= $product['id'] ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Artisan -->
    <div class="container mb-5">
        <h2 class="section-title">À propos de l'artisan</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="artisan-card">
                    <img src="<?= !empty($product['artisan_image']) ? $product['artisan_image'] : 'images/default-artisan.jpg' ?>" class="artisan-img" alt="<?= $product['artisan_name'] ?>">
                    <div class="p-3">
                        <h4><?= $product['artisan_name'] ?></h4>
                        <p class="text-muted"><?= substr($product['artisan_description'], 0, 100) ?>...</p>
                        <a href="artisan.php?id=<?= $product['artisan_id'] ?>" class="btn btn-outline-primary">Voir plus</a>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="bg-white p-4 rounded">
                    <h4>Description de l'artisan</h4>
                    <p><?= nl2br($product['artisan_description']) ?></p>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>Coordonnées</h5>
                            <?php if (!empty($product['artisan_email'])): ?>
                            <p><i class="fas fa-envelope mr-2"></i> <?= $product['artisan_email'] ?></p>
                            <?php endif; ?>
                            <?php if (!empty($product['artisan_phone'])): ?>
                            <p><i class="fas fa-phone mr-2"></i> <?= $product['artisan_phone'] ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h5>Spécialités</h5>
                            <p><?= $product['category_name'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits similaires -->
    <?php if (!empty($similar_products)): ?>
    <div class="bg-light py-5">
        <div class="container">
            <h2 class="section-title">Produits similaires</h2>
            <div class="row">
                <?php foreach ($similar_products as $similar): ?>
                <div class="col-md-3">
                    <div class="card similar-product-card h-100">
                        <?php if (!empty($similar['images'])): ?>
                            <img src="<?= $similar['images'][0] ?>" class="card-img-top similar-product-img" alt="<?= $similar['name'] ?>">
                        <?php else: ?>
                            <img src="images/default-product.jpg" class="card-img-top similar-product-img" alt="Image par défaut">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= $similar['name'] ?></h5>
                            <p class="card-text text-muted"><?= substr($similar['description'], 0, 50) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold text-primary"><?= number_format($similar['price'], 2) ?> €</span>
                                <a href="voirplus.php?id=<?= $similar['id'] ?>" class="btn btn-sm btn-outline-primary">Voir plus</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    
    <script>
    function changeMainImage(src, element) {
        // Mettre à jour l'image principale
        document.getElementById('mainImage').src = src;
        
        // Mettre à jour les miniatures actives
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });
        element.classList.add('active');
    }
    </script>
</body>
</html>