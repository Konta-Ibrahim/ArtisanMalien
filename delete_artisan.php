<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer l'artisan
    $sql = "DELETE FROM artisans WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    // Redirection vers la page des artisans
    header('Location: artisans.php');
    exit;
}
?>
