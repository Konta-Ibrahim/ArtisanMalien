<?php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'artisans_db';
$username = 'root'; // à adapter
$password = '';     // à adapter

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch (PDOException $e) {
    echo json_encode([]);
    exit;
}

// Récupère la catégorie depuis l’URL
$category = $_GET['category'] ?? 'all';

// Requête SQL selon la catégorie
if ($category === 'all') {
    $sql = "SELECT a.*, c.slug AS category_slug, c.name AS category_name 
            FROM artisans a 
            JOIN categories c ON a.category_id = c.id";
    $stmt = $pdo->prepare($sql);
} else {
    $sql = "SELECT a.*, c.slug AS category_slug, c.name AS category_name 
            FROM artisans a 
            JOIN categories c ON a.category_id = c.id 
            WHERE c.slug = :category";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':category', $category);
}

$stmt->execute();
$artisans = $stmt->fetchAll(PDO::FETCH_ASSOC);

$data = [];

foreach ($artisans as $artisan) {
    $data[] = [
        'id' => $artisan['id'],
        'name' => $artisan['name'],
        'description' => $artisan['description'],
        'location' => $artisan['location'],
        'phone' => $artisan['phone'],
        'email' => $artisan['email'],
        'image' => $artisan['image_path'],
        'rating' => round($artisan['rating']),
        'reviews' => $artisan['review_count'],
        'category' => $artisan['category_name']
    ];
}

echo json_encode($data);
?>
