<?php
session_start();


// Connexion à la base de données
$db_host = '127.0.0.1:3306';
$db_name = 'artisans_db';
$db_user = 'root';
$db_pass = '';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Échec de la connexion à la base de données: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

// Initialisation du panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [
        'items' => [],
        'total' => 0,
        'count' => 0
    ];
}

// Traitement du formulaire
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artisan_id = (int)$_POST['artisan_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    
    // Insérer le produit
    $query = "INSERT INTO artisan_products (artisan_id, name, description, price, category_id, is_available, created_at)
              VALUES ($artisan_id, '$name', '$description', $price, $category_id, 1, NOW())";
    
    if (mysqli_query($conn, $query)) {
        $product_id = mysqli_insert_id($conn);
        
        // Traitement des images
        if (!empty($_FILES['images']['name'][0])) {
            if (!file_exists('images/products')) {
                mkdir('images/products', 0777, true);
            }
            
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $image_name = uniqid() . '_' . basename($_FILES['images']['name'][$key]);
                    $upload_path = 'images/products/' . $image_name;
                    
                    if (move_uploaded_file($tmp_name, $upload_path)) {
                        $query = "INSERT INTO product_images (product_id, image_path, is_primary, created_at)
                                  VALUES ($product_id, '$upload_path', " . ($key === 0 ? 1 : 0) . ", NOW())";
                        mysqli_query($conn, $query);
                    }
                }
            }
        }
        
        header("Location: admin_add_product.php?success=1");
        exit();
    } else {
        $error = "Erreur lors de l'ajout du produit: " . mysqli_error($conn);
    }
}

// Récupérer les données pour les selects
$artisans = [];
$categories = [];
$products = [];

// Récupérer artisans
$query = "SELECT id, name FROM artisans ORDER BY name";
$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $artisans[$row['id']] = $row;
    }
}

// Récupérer catégories
$query = "SELECT id, name FROM categories ORDER BY name";
$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[$row['id']] = $row;
    }
}

// Récupérer produits
$query = "SELECT ap.*, a.name AS artisan_name, c.name AS category_name,
         (SELECT image_path FROM product_images WHERE product_id = ap.id AND is_primary = 1 LIMIT 1) AS image
         FROM artisan_products ap
         LEFT JOIN artisans a ON ap.artisan_id = a.id
         LEFT JOIN categories c ON ap.category_id = c.id
         ORDER BY ap.created_at DESC";

$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    while ($product = mysqli_fetch_assoc($result)) {
        $products[] = $product;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
    <?php include 'admin-header.php'; ?>
    
    <main class="admin-container">
        <h2>Ajouter une œuvre/produit</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Produit ajouté avec succès!</div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="product-form">
            <div class="mb-3">
                <label class="form-label">Artisan</label>
                <select name="artisan_id" class="form-select" required>
                    <?php foreach ($artisans as $id => $artisan): ?>
                        <option value="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($artisan['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Nom du produit</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Catégorie</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($categories as $id => $category): ?>
                        <option value="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Images du produit</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                <small class="text-muted">Vous pouvez sélectionner plusieurs images</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Ajouter le produit</button>
        </form>

        <hr class="my-4">
        
        <h2>Produits publiés</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): 
                    $productName = $product['name'] ?? 'Nom non disponible';
                    $productDescription = $product['description'] ?? 'Description non disponible';
                    $productPrice = isset($product['price']) ? number_format($product['price'], 2) : '0.00';
                    $artisanName = $product['artisan_name'] ?? 'Artisan inconnu';
                    $categoryName = $product['category_name'] ?? 'Catégorie inconnue';
                    $imagePath = !empty($product['image']) ? $product['image'] : 'images/default.jpg';
                    ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="<?= htmlspecialchars($imagePath) ?>" class="card-img-top" alt="<?= htmlspecialchars($productName) ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($productName) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($productDescription) ?></p>
                                <p><strong>Prix :</strong> <?= $productPrice ?> €</p>
                                <p><strong>Artisan :</strong> <?= htmlspecialchars($artisanName) ?></p>
                                <p><strong>Catégorie :</strong> <?= htmlspecialchars($categoryName) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-muted">Aucun produit publié pour le moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>