<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding-left: 220px; /* Espace pour le sidebar */
}

.dashboard-container {
    padding: 40px 20px;
    max-width: 900px;
    margin: 0 auto;
}

.dashboard-container h2 {
    font-size: 2rem;
    color: #343a40;
    margin-bottom: 30px;
    text-align: center;
}

.dashboard-container ul {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.dashboard-container li {
    background-color: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    width: 260px;
    text-align: center;
    padding: 20px;
}

.dashboard-container li:hover {
    background-color: #f1f3f5;
    transform: translateY(-5px);
}

.dashboard-container a {
    text-decoration: none;
    font-size: 1.1rem;
    color: #0d6efd;
    font-weight: 600;
}
</style>

</head>
<body>
<?php include 'admin-header.php'; ?>

    <div class="dashboard-container">
        <h2>Bienvenue dans l'espace d'administration</h2>
        <ul>
            <li><a href="categories.php">📁 Gérer les Catégories</a></li>
            <li><a href="artisans.php">👷 Gérer les Artisans</a></li>
        </ul>
    </div>
</body>
</html>
