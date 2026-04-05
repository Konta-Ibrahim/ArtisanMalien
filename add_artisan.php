<?php
include 'db.php';
include 'admin-header.php';

// Traitement du formulaire
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validation des entrées
        $required_fields = ['name', 'category_id', 'image'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Le champ $field est obligatoire");
            }
        }

        // Traitement de l'image principale
        $mainImageName = uniqid() . '_' . basename($_FILES['image']['name']);
        $mainImagePath = 'images/artisans/' . $mainImageName;
        
        // Créer le répertoire s'il n'existe pas
        if (!file_exists('images/artisans')) {
            mkdir('images/artisans', 0777, true);
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $mainImagePath)) {
            throw new Exception('Échec de l\'upload de l\'image principale.');
        }

        // Insertion dans la table artisans
        $stmt = $pdo->prepare("INSERT INTO artisans (category_id, name, description, location, phone, email, image_path) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['category_id'],
            $_POST['name'],
            $_POST['description'] ?? null,
            $_POST['location'] ?? null,
            $_POST['phone'] ?? null,
            $_POST['email'] ?? null,
            $mainImagePath
        ]);

        $artisanId = $pdo->lastInsertId();

        // Traitement des images secondaires (galerie)
        if (!empty($_FILES['gallery_images']['name'][0])) {
            foreach ($_FILES['gallery_images']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['gallery_images']['error'][$index] === 0) {
                    $filename = uniqid() . '_' . basename($_FILES['gallery_images']['name'][$index]);
                    $targetPath = 'images/artisans/gallery/' . $filename;

                    // Créer le répertoire s'il n'existe pas
                    if (!file_exists('images/artisans/gallery')) {
                        mkdir('images/artisans/gallery', 0777, true);
                    }

                    if (move_uploaded_file($tmpName, $targetPath)) {
                        $stmtImg = $pdo->prepare("INSERT INTO artisan_images (artisan_id, image_path) VALUES (?, ?)");
                        $stmtImg->execute([$artisanId, $targetPath]);
                    }
                }
            }
        }

        $success_message = 'Artisan ajouté avec succès avec ses images.';
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

// Récupérer les catégories pour le select
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un Artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
<?php include 'admin-header.php'; ?>

<div class="admin-container">
    <h1 class="admin-title">👨‍🔧 Ajouter un Artisan</h1>
    
    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>
    
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>
    
    <div class="artisan-form-container">
        <form method="POST" enctype="multipart/form-data" class="artisan-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nom *</label>
                    <input type="text" name="name" id="name" placeholder="Nom complet" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Catégorie *</label>
                    <select name="category_id" id="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" placeholder="Description de l'artisan"></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="location">Localisation</label>
                    <input type="text" name="location" id="location" placeholder="Ville, région">
                </div>
                
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="text" name="phone" id="phone" placeholder="Numéro de téléphone">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" placeholder="Adresse email">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="image">Image principale *</label>
                    <input type="file" name="image" id="image" accept="image/*" required>
                    <small class="form-hint">Image de présentation de l'artisan</small>
                </div>
                
                <div class="form-group">
                    <label for="gallery_images">Galerie d'images</label>
                    <input type="file" name="gallery_images[]" id="gallery_images" multiple accept="image/*">
                    <small class="form-hint">Images supplémentaires (optionnel)</small>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Ajouter l'artisan
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="admin-navbar.js"></script>
</body>
</html>