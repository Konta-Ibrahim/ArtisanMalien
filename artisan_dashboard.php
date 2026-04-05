<?php
session_start();
include 'db.php';

// Vérifier si l'artisan est connecté
if (!isset($_SESSION['artisan_id'])) {
    header("Location: login_artisan.php");
    exit();
}

// Récupérer les informations de l'artisan
$artisan_id = $_SESSION['artisan_id'];
$stmt = $pdo->prepare("SELECT * FROM artisans WHERE id = ?");
$stmt->execute([$artisan_id]);
$artisan = $stmt->fetch();

// Récupérer les produits de l'artisan
$products = $pdo->prepare("SELECT p.*, c.name as category_name 
                          FROM artisan_products p
                          JOIN categories c ON p.category_id = c.id
                          WHERE p.artisan_id = ?
                          ORDER BY p.created_at DESC");
$products->execute([$artisan_id]);
$products = $products->fetchAll();

// Gestion de l'ajout de produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Insérer le produit avec is_available = 1 (disponible dans la boutique)
        $stmt = $pdo->prepare("INSERT INTO artisan_products 
                              (artisan_id, name, description, price, category_id, is_available) 
                              VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->execute([$artisan_id, $name, $description, $price, $category_id]);
        $product_id = $pdo->lastInsertId();
        
        // Gestion des images
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = 'uploads/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $filename = uniqid() . '_' . basename($_FILES['images']['name'][$key]);
                $target = $uploadDir . $filename;
                
                if (move_uploaded_file($tmp_name, $target)) {
                    $stmt = $pdo->prepare("INSERT INTO product_images 
                                          (product_id, image_path) 
                                          VALUES (?, ?)");
                    $stmt->execute([$product_id, $target]);
                }
            }
        }
        
        $pdo->commit();
        header("Location: artisan_dashboard.php?success=1");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de l'ajout du produit: " . $e->getMessage();
    }
}

// Gestion de la suppression de produit
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    
    try {
        $pdo->beginTransaction();
        
        // Supprimer les images associées
        $images = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
        $images->execute([$product_id]);
        
        foreach ($images->fetchAll() as $image) {
            if (file_exists($image['image_path'])) {
                unlink($image['image_path']);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM product_images WHERE product_id = ?");
        $stmt->execute([$product_id]);
        
        // Supprimer le produit
        $stmt = $pdo->prepare("DELETE FROM artisan_products WHERE id = ? AND artisan_id = ?");
        $stmt->execute([$product_id, $artisan_id]);
        
        $pdo->commit();
        header("Location: artisan_dashboard.php?deleted=1");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la suppression du produit: " . $e->getMessage();
    }
}

// Gestion de la visibilité du produit
if (isset($_GET['toggle_visibility'])) {
    $product_id = $_GET['toggle_visibility'];
    
    try {
        // Récupérer l'état actuel
        $stmt = $pdo->prepare("SELECT is_available FROM artisan_products WHERE id = ? AND artisan_id = ?");
        $stmt->execute([$product_id, $artisan_id]);
        $current_state = $stmt->fetchColumn();
        
        // Basculer l'état
        $new_state = $current_state ? 0 : 1;
        
        $stmt = $pdo->prepare("UPDATE artisan_products SET is_available = ? WHERE id = ? AND artisan_id = ?");
        $stmt->execute([$new_state, $product_id, $artisan_id]);
        
        header("Location: artisan_dashboard.php?updated=1");
        exit();
    } catch (Exception $e) {
        $error = "Erreur lors de la mise à jour du produit: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .main-content {
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .product-img {
            height: 200px;
            object-fit: cover;
        }
        .btn-add-product {
            margin-bottom: 20px;
        }
        .visibility-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4><?= htmlspecialchars($artisan['name']) ?></h4>
                        <small><?= htmlspecialchars($artisan['email']) ?></small>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="artisan_dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#addProductModal">
                                <i class="fas fa-plus-circle me-2"></i>Ajouter un produit
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="boutique.php?artisan=<?= $artisan_id ?>">
                                <i class="fas fa-store me-2"></i>Voir ma boutique
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout_artisan.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Mes produits</h1>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Produit ajouté avec succès!</div>
                <?php endif; ?>

                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success">Produit supprimé avec succès!</div>
                <?php endif; ?>

                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success">Visibilité du produit mise à jour!</div>
                <?php endif; ?>

                <button type="button" class="btn btn-primary btn-add-product" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </button>

                <?php if (empty($products)): ?>
                    <div class="alert alert-info">Vous n'avez pas encore ajouté de produits.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                            <div class="col-md-4">
                                <div class="card">
                                    <?php
                                    $images = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? LIMIT 1");
                                    $images->execute([$product['id']]);
                                    $image = $images->fetch();
                                    
                                    // Badge de visibilité
                                    $visibility_class = $product['is_available'] ? 'bg-success' : 'bg-secondary';
                                    $visibility_text = $product['is_available'] ? 'Visible' : 'Masqué';
                                    ?>
                                    <span class="badge visibility-badge <?= $visibility_class ?>"><?= $visibility_text ?></span>
                                    
                                    <?php if ($image): ?>
                                        <img src="<?= htmlspecialchars($image['image_path']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($product['name']) ?>">
                                    <?php else: ?>
                                        <img src="images/default-product.jpg" class="card-img-top product-img" alt="Image par défaut">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                                        <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-primary fw-bold"><?= number_format($product['price'], 2) ?> €</span>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($product['category_name']) ?></span>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <div class="d-flex justify-content-between">
                                            <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            <div>
                                                <a href="artisan_dashboard.php?toggle_visibility=<?= $product['id'] ?>" class="btn btn-sm <?= $product['is_available'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                                    <i class="fas fa-eye<?= $product['is_available'] ? '-slash' : '' ?>"></i> <?= $product['is_available'] ? 'Masquer' : 'Afficher' ?>
                                                </a>
                                                <a href="artisan_dashboard.php?delete_product=<?= $product['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?')">
                                                    <i class="fas fa-trash"></i> Supprimer
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Modal pour ajouter un produit -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addProductModalLabel">Ajouter un nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du produit</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Prix (€)</label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Catégorie</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <?php
                                    $categories = $pdo->query("SELECT * FROM categories WHERE id != 1")->fetchAll();
                                    foreach ($categories as $category) {
                                        echo "<option value='{$category['id']}'>{$category['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="images" class="form-label">Images du produit</label>
                            <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                            <small class="text-muted">Vous pouvez sélectionner plusieurs images</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" name="add_product" class="btn btn-primary">Ajouter le produit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>