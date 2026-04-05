<?php 
include 'db.php';
include 'admin-header.php'; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Artisans</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
<?php include 'admin-header.php'; ?>

<div class="admin-container">
    <h2 class="admin-title">👨‍🔧 Gestion des Artisans</h2>
    
    <div class="artisan-actions">
        <a href="add_artisan.php" class="btn-add-artisan">
            <i class="fas fa-plus"></i> Ajouter un artisan
        </a>
    </div>

    <div class="table-responsive">
        <table class="artisan-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Ville</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT artisans.*, categories.name as category FROM artisans 
                        JOIN categories ON artisans.category_id = categories.id";
                $stmt = $pdo->query($sql);
                while ($row = $stmt->fetch()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td class="actions">
                            <a href="edit_artisan.php?id=<?= $row['id'] ?>" class="btn-edit">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <a href="delete_artisan.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet artisan ?')">
                                <i class="fas fa-trash-alt"></i> Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="admin-navbar.js"></script>
</body>
</html>