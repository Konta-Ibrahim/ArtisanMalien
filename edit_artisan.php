<?php
include 'db.php';
include 'admin-header.php';



// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $name = htmlspecialchars($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $location = htmlspecialchars($_POST['location']);

    $sql = "UPDATE artisans SET name = ?, category_id = ?, location = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $category_id, $location, $id]);

    header('Location: artisans.php');
    exit;
}

// Récupération de l'artisan à modifier
$id = (int)$_GET['id'];
$sql = "SELECT * FROM artisans WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$artisan = $stmt->fetch();

if (!$artisan) {
    header('Location: artisans.php');
    exit;
}

// Récupération des catégories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Artisan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
<?php include 'admin-header.php'; ?>

<div class="admin-container">
    <div class="edit-artisan-form">
        <h1 class="admin-title">✏️ Modifier Artisan</h1>
        
        <form method="POST" class="artisan-form">
            <input type="hidden" name="id" value="<?= $artisan['id'] ?>">
            
            <div class="form-group">
                <label for="name">Nom</label>
                <input type="text" name="name" id="name" 
                       value="<?= htmlspecialchars($artisan['name']) ?>" 
                       required class="form-control">
            </div>
            
            <div class="form-group">
                <label for="category_id">Catégorie</label>
                <select name="category_id" id="category_id" required class="form-control">
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>" 
                            <?= $category['id'] == $artisan['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="location">Ville</label>
                <input type="text" name="location" id="location" 
                       value="<?= htmlspecialchars($artisan['location']) ?>" 
                       required class="form-control">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-update">
                    <i class="fas fa-save"></i> Mettre à jour
                </button>
                <a href="artisans.php" class="btn btn-secondary btn-back">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="admin-navbar.js"></script>
</body>
</html>