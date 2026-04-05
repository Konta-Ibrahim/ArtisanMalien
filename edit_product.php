<?php
session_start();
include 'db.php';

// Vérifier si l'artisan est connecté
if (!isset($_SESSION['artisan_id'])) {
    header("Location: login_artisan.php");
    exit();
}

// Vérifier si l'ID du produit est fourni
if (!isset($_GET['id'])) {
    header("Location: artisan_dashboard.php");
    exit();
}

$product_id = $_GET['id'];
$artisan_id = $_SESSION['artisan_id'];

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM artisan_products WHERE id = ? AND artisan_id = ?");
$stmt->execute([$product_id, $artisan_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: artisan_dashboard.php");
    exit();
}

// Récupérer les images du produit
$images = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
$images->execute([$product_id]);
$images = $images->fetchAll();

// Gestion de la mise à jour du produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Mettre à jour le produit
        $stmt = $pdo->prepare("UPDATE artisan_products 
                              SET name = ?, description = ?, price = ?, category_id = ?, updated_at = CURRENT_TIMESTAMP
                              WHERE id = ? AND artisan_id = ?");
        $stmt->execute([$name, $description, $price, $category_id, $product_id, $artisan_id]);
        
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
        
        // Gestion de la suppression d'images
        if (!empty($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $image_id) {
                // Récupérer le chemin de l'image
                $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ?");
                $stmt->execute([$image_id]);
                $image = $stmt->fetch();
                
                if ($image && file_exists($image['image_path'])) {
                    unlink($image['image_path']);
                }
                
                // Supprimer l'entrée de la base de données
                $stmt = $pdo->prepare("DELETE FROM product_images WHERE id = ?");
                $stmt->execute([$image_id]);
            }
        }
        
        $pdo->commit();
        header("Location: artisan_dashboard.php?updated=1");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Erreur lors de la mise à jour du produit: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .product-form {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .image-thumbnail {
            width: 100px;
            height: 100px;
            object-fit: cover;
            margin-right: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .image-container {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .image-item {
            position: relative;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .delete-checkbox {
            position: absolute;
            top: 5px;
            right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="product-form">
            <h2 class="mb-4">Modifier le produit</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Nom du produit</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Prix (€)</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label">Catégorie</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <?php
                            $categories = $pdo->query("SELECT * FROM categories WHERE id != 1")->fetchAll();
                            foreach ($categories as $category) {
                                $selected = $category['id'] == $product['category_id'] ? 'selected' : '';
                                echo "<option value='{$category['id']}' $selected>{$category['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Images actuelles</label>
                    <div class="image-container">
                        <?php if (empty($images)): ?>
                            <p>Aucune image pour ce produit.</p>
                        <?php else: ?>
                            <?php foreach ($images as $image): ?>
                                <div class="image-item">
                                    <img src="<?= htmlspecialchars($image['image_path']) ?>" class="image-thumbnail">
                                    <div class="form-check delete-checkbox">
                                        <input class="form-check-input" type="checkbox" name="delete_images[]" value="<?= $image['id'] ?>" id="delete_<?= $image['id'] ?>">
                                        <label class="form-check-label" for="delete_<?= $image['id'] ?>">Supprimer</label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="images" class="form-label">Ajouter de nouvelles images</label>
                    <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                    <small class="text-muted">Vous pouvez sélectionner plusieurs images</small>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="artisan_dashboard.php" class="btn btn-secondary">Retour</a>
                    <button type="submit" name="update_product" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>