<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "artisans_db");

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image_url = $_POST['image_url'];
    $link_url = $_POST['link_url'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $db->prepare("INSERT INTO intrusive_ads (title, content, image_url, link_url, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image_url, $link_url, $start_date, $end_date, $is_active]);
    
    header('Location: admin.php?success=1');
    exit;
}

// Récupérer les annonces actives
$ads = $db->query("SELECT * FROM intrusive_ads WHERE is_active = 1 AND start_date <= NOW() AND end_date >= NOW()")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Annonces</title>
    <style>
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 8px; }
    </style>
</head>
<body>
    <h1>Créer une nouvelle annonce</h1>
    <form method="post">
        <div class="form-group">
            <label>Titre:</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Contenu:</label>
            <textarea name="content" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <label>URL de l'image:</label>
            <input type="url" name="image_url">
        </div>
        <div class="form-group">
            <label>URL du lien:</label>
            <input type="url" name="link_url" required>
        </div>
        <div class="form-group">
            <label>Date de début:</label>
            <input type="datetime-local" name="start_date" required>
        </div>
        <div class="form-group">
            <label>Date de fin:</label>
            <input type="datetime-local" name="end_date" required>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" checked> Active
            </label>
        </div>
        <button type="submit">Créer l'annonce</button>
    </form>
</body>
</html>