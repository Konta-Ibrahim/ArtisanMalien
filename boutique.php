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
$db_pass = 'Konta009%';

// Tentative de connexion
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Vérifier la connexion
if (!$conn) {
    die("Échec de la connexion à la base de données: " . mysqli_connect_error());
}

// Définir le charset
mysqli_set_charset($conn, 'utf8mb4');

// Récupérer les catégories depuis la base de données
$categories = [];
$query = "SELECT id, name, slug FROM categories";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[$row['id']] = $row;
    }
} else {
    die("Erreur lors de la récupération des catégories: " . mysqli_error($conn));
}

// Récupérer les artisans depuis la base de données
$artisans = [];
$query = "SELECT id, name FROM artisans";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $artisans[$row['id']] = $row;
    }
} else {
    die("Erreur lors de la récupération des artisans: " . mysqli_error($conn));
}

// Récupérer les produits selon les filtres
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : null;
$artisan_filter = isset($_GET['artisan']) ? (int)$_GET['artisan'] : null;

$query = "SELECT p.*, a.name as artisan_name, c.name as category_name 
          FROM artisan_products p
          JOIN artisans a ON p.artisan_id = a.id
          JOIN categories c ON p.category_id = c.id
          WHERE p.is_available = 1";

if ($category_filter) {
    $query .= " AND p.category_id = $category_filter";
}
if ($artisan_filter) {
    $query .= " AND p.artisan_id = $artisan_filter";
}

$query .= " ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);

$products = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $images_query = "SELECT image_path FROM product_images WHERE product_id = {$row['id']}";
        $images_result = mysqli_query($conn, $images_query);
        $row['images'] = [];
        if ($images_result) {
            while ($image_row = mysqli_fetch_assoc($images_result)) {
                $row['images'][] = $image_row['image_path'];
            }
        }
        $products[$row['id']] = $row;
    }
}

// Gestion des actions du panier
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    switch ($action) {
        case 'ajouter':
            if (array_key_exists($id, $products)) {
                if (isset($_SESSION['panier']['items'][$id])) {
                    $_SESSION['panier']['items'][$id]['quantite']++;
                } else {
                    $_SESSION['panier']['items'][$id] = [
                        'produit' => $products[$id],
                        'quantite' => 1
                    ];
                }
                updateCartTotal();
            }
            break;

        case 'supprimer':
            if (isset($_SESSION['panier']['items'][$id])) {
                unset($_SESSION['panier']['items'][$id]);
                updateCartTotal();
            }
            break;

        case 'modifier':
            if (isset($_SESSION['panier']['items'][$id]) && isset($_POST['quantite'])) {
                $quantite = (int)$_POST['quantite'];
                if ($quantite > 0) {
                    $_SESSION['panier']['items'][$id]['quantite'] = $quantite;
                } else {
                    unset($_SESSION['panier']['items'][$id]);
                }
                updateCartTotal();
            }
            break;

        case 'vider':
            $_SESSION['panier'] = [
                'items' => [],
                'total' => 0,
                'count' => 0
            ];
            break;
    }

    header("Location: boutique.php");
    exit();
}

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
    <title>Boutique Artisanale | Découvrez les créations de nos artisans</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Découvrez les créations de nos artisans</h1>
            <p>Des produits uniques et artisanaux, fabriqués avec passion par nos talentueux artisans locaux.</p>
            <a href="#produits" class="btn btn-primary">Voir les produits</a>
        </div>
    </section>

    <div class="main-container">
        <!-- Panneau principal des produits -->
        <div class="products-panel" id="produits">
            <!-- Filtres -->
            <div class="mb-4">
                <h4>Filtrer :</h4>
                <div class="d-flex flex-wrap">
                    <a href="boutique.php" class="btn btn-outline-secondary filter-btn <?= !$category_filter && !$artisan_filter ? 'active' : '' ?>">
                        Tous les produits
                    </a>
                    
                    <!-- Filtre par catégorie -->
                    <div class="dropdown mr-2 mb-2">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="categoryDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= $category_filter ? $categories[$category_filter]['name'] : 'Catégories' ?>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="categoryDropdown">
                            <?php foreach ($categories as $id => $category): ?>
                                <a class="dropdown-item" href="boutique.php?category=<?= $id ?><?= $artisan_filter ? '&artisan='.$artisan_filter : '' ?>">
                                    <?= $category['name'] ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Filtre par artisan -->
                    <div class="dropdown mr-2 mb-2">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="artisanDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?= $artisan_filter ? $artisans[$artisan_filter]['name'] : 'Artisans' ?>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="artisanDropdown">
                            <?php foreach ($artisans as $id => $artisan): ?>
                                <a class="dropdown-item" href="boutique.php?artisan=<?= $id ?><?= $category_filter ? '&category='.$category_filter : '' ?>">
                                    <?= $artisan['name'] ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des produits -->
            <h2 class="mb-4">
                <?php 
                if ($category_filter && $artisan_filter) {
                    echo "Produits de {$artisans[$artisan_filter]['name']} dans la catégorie {$categories[$category_filter]['name']}";
                } elseif ($category_filter) {
                    echo "Catégorie : {$categories[$category_filter]['name']}";
                } elseif ($artisan_filter) {
                    echo "Produits de {$artisans[$artisan_filter]['name']}";
                } else {
                    echo 'Tous nos produits artisanaux';
                }
                ?>
            </h2>
            
            <?php if (empty($products)): ?>
                <div class="alert alert-info">Aucun produit disponible avec ces critères de recherche.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <?php if (!empty($product['images'])): ?>
                                    <img src="<?= $product['images'][0] ?>" class="card-img-top img-produit" alt="<?= $product['name'] ?>">
                                <?php else: ?>
                                    <img src="images/default-product.jpg" class="card-img-top img-produit" alt="Image par défaut">
                                <?php endif; ?>
                                <span class="artisan-badge"><?= $product['artisan_name'] ?></span>
                                <div class="card-body">
                                    <h5 class="card-title"><?= $product['name'] ?></h5>
                                    <p class="card-text"><?= substr($product['description'], 0, 60) ?>...</p>
                                    <span class="h5 text-primary"><?= number_format($product['price'], 2) ?> €</span>
                                    <div class="d-flex justify-content-between align-items-center">
                                       
                                        <div>
                                            <a href="voirplus.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary mr-2">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="?action=ajouter&id=<?= $product['id'] ?>" class="btn btn-primary">
                                                <i class="fas fa-cart-plus"></i>Ajouter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Panneau latéral du panier -->
        <div class="cart-panel" id="panier">
            <h2 class="mb-4" style="background-color: black;">
                <i class="fas fa-shopping-cart"></i> Votre panier
                <?php if ($_SESSION['panier']['count'] > 0): ?>
                    <span class="badge badge-primary"><?= $_SESSION['panier']['count'] ?> article(s)</span>
                <?php endif; ?>
            </h2>
            
            <?php if (empty($_SESSION['panier']['items'])): ?>
                <div class="alert alert-info">Votre panier est vide.</div>
                <p>Ajoutez des produits pour commencer vos achats.</p>
            <?php else: ?>
                <div class="list-group mb-3">
                    <?php foreach ($_SESSION['panier']['items'] as $id => $item): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($item['produit']['images'])): ?>
                                        <img src="<?= $item['produit']['images'][0] ?>" class="cart-item-img mr-2">
                                    <?php else: ?>
                                        <img src="images/default-product.jpg" class="cart-item-img mr-2">
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="mb-0"><?= $item['produit']['name'] ?></h6>
                                        <small>Artisan: <?= $item['produit']['artisan_name'] ?></small><br>
                                        <small><?= number_format($item['produit']['price'], 2) ?> €</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <form method="post" action="?action=modifier&id=<?= $id ?>" class="form-inline">
                                        <input type="number" name="quantite" value="<?= $item['quantite'] ?>" min="1" class="form-control form-control-sm quantity-input">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary ml-1">
                                            <i class="fas fa-sync-alt fa-xs"></i>
                                        </button>
                                    </form>
                                    <a href="?action=supprimer&id=<?= $id ?>" class="btn btn-sm btn-outline-danger ml-2">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Récapitulatif</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total articles :</span>
                            <span><?= $_SESSION['panier']['count'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between font-weight-bold">
                            <span>Total à payer :</span>
                            <span><?= number_format($_SESSION['panier']['total'], 2) ?> €</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column">
                    <a href="?action=vider" class="btn btn-danger mb-2">
                        <i class="fas fa-trash"></i> Vider le panier
                    </a>
                    <a href="checkout.php" class="btn btn-success">
                        <i class="fas fa-credit-card"></i> Passer la commande
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal d'aperçu du produit -->
    <div class="modal fade" id="productPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewProductTitle"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div id="productCarousel" class="carousel slide product-carousel" data-ride="carousel">
                                <div class="carousel-inner" id="previewProductCarousel">
                                    <!-- Les images seront ajoutées dynamiquement -->
                                </div>
                                <a class="carousel-control-prev" href="#productCarousel" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Précédent</span>
                                </a>
                                <a class="carousel-control-next" href="#productCarousel" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Suivant</span>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="preview-price" id="previewProductPrice"></div>
                                <span class="badge badge-secondary">Artisan: <span id="previewProductArtisan"></span></span>
                            </div>
                            <div class="preview-description" id="previewProductDescription"></div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <i class="fas fa-arrow-left"></i> Continuer mes achats
                                </button>
                                <a id="previewAddToCart" href="#" class="btn btn-primary">
                                    <i class="fas fa-cart-plus"></i> Ajouter au panier
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
    <?php include 'footer.php'; ?>
</body>
</html>