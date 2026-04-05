<?php
header('Content-Type: application/json');

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "artisans_db");

// Récupérer une annonce active aléatoire
$stmt = $db->query("SELECT * FROM intrusive_ads WHERE is_active = 1 AND start_date <= NOW() AND end_date >= NOW() ORDER BY RAND() LIMIT 1");
$ad = $stmt->fetch(PDO::FETCH_ASSOC);

if ($ad) {
    echo json_encode(['success' => true, 'ad' => $ad]);
} else {
    echo json_encode(['success' => false]);
}
?>