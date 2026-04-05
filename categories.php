<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Créer
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
    $stmt->execute([$name, $slug]);
}

// Supprimer
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
}

// Lire
$categories = $pdo->query("SELECT * FROM categories");

// Modifier
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch();
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
    $stmt->execute([$name, $slug, $id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Catégories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
<?php include 'admin-header.php'; ?>

<div class="admin-container">
    <h2 class="admin-title">📁 Gestion des Catégories</h2>

    <!-- Formulaire -->
    <form method="post" class="category-form">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($cat['name']) ?>" class="form-control" placeholder="Nom" required>
            <input type="text" name="slug" value="<?= htmlspecialchars($cat['slug']) ?>" class="form-control" placeholder="Slug" required>
            <button type="submit" name="update" class="btn btn-warning">Mettre à jour</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Annuler</a>
        <?php else: ?>
            <input type="text" name="name" class="form-control" placeholder="Nom" required>
            <input type="text" name="slug" class="form-control" placeholder="Slug" required>
            <button type="submit" name="add" class="btn btn-success">Ajouter</button>
        <?php endif; ?>
    </form>

    <!-- Tableau -->
    <div class="table-responsive">
        <table class="category-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $categories->fetch()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['slug']) ?></td>
                        <td class="text-center">
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-primary">✏️</a>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie ?')">🗑️</a>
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