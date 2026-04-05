<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "Konta009%", "artisans_db");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}




include 'db.php'; // Connexion à la base

$id = $_GET['id'] ?? 0;

// Artisan principal
$stmt = $pdo->prepare("SELECT * FROM artisans WHERE id = ?");
$stmt->execute([$id]);
$artisan = $stmt->fetch();

// Images secondaires
$stmtImgs = $pdo->prepare("SELECT image_path FROM artisan_images WHERE artisan_id = ?");
$stmtImgs->execute([$id]);
$images = $stmtImgs->fetchAll(PDO::FETCH_COLUMN); // Juste les paths


// Traitement du formulaire d'avis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $artisanId = intval($_POST['artisan_id']);
    $clientName = $conn->real_escape_string($_POST['client_name']);
    $clientPhone = $conn->real_escape_string($_POST['client_phone']);
    $clientEmail = $conn->real_escape_string($_POST['client_email']);
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    $stmt = $conn->prepare("INSERT INTO reviews (artisan_id, client_name, client_phone, client_email, rating, comment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssis", $artisanId, $clientName, $clientPhone, $clientEmail, $rating, $comment);
    
    if ($stmt->execute()) {
        // Mise à jour de la note moyenne et du nombre d'avis
        $updateStmt = $conn->prepare("
            UPDATE artisans SET 
            rating = (SELECT AVG(rating) FROM reviews WHERE artisan_id = ?),
            review_count = (SELECT COUNT(*) FROM reviews WHERE artisan_id = ?)
            WHERE id = ?
        ");
        $updateStmt->bind_param("iii", $artisanId, $artisanId, $artisanId);
        $updateStmt->execute();
        
        $successMessage = "Votre avis a été enregistré avec succès !";
    } else {
        $errorMessage = "Erreur lors de l'enregistrement de l'avis : " . $conn->error;
    }
}

// Récupérer l'ID de l'artisan
$artisanId = isset($_GET['id']) ? intval($_GET['id']) : null;

// Récupérer les paramètres de filtrage
$categoryFilter = isset($_GET['category']) ? intval($_GET['category']) : null;
$locationFilter = isset($_GET['location']) ? $conn->real_escape_string($_GET['location']) : null;

// Fonction pour convertir note numérique en étoiles
function renderStars($rating) {
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5 ? true : false;
    $html = str_repeat("★", $fullStars);
    if ($halfStar) $html .= "½";
    $html .= str_repeat("☆", 5 - ceil($rating));
    return $html;
}


$artisanId = isset($_GET['id']) ? (int) $_GET['id'] : null;

if ($artisanId) {
    $stmt = $conn->prepare("SELECT a.*, c.name AS category_name FROM artisans a JOIN categories c ON a.category_id = c.id WHERE a.id = ?");
    $stmt->bind_param("i", $artisanId);
    $stmt->execute();
    $result = $stmt->get_result();
    $artisan = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $artisanId ? "Profil Artisan" : "Liste des Artisans" ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
      /* Reset et styles de base */

/* Variables CSS */
:root {
  --primary-color: #4361ee;
  --secondary-color: #3f37c9;
  --accent-color: #4895ef;
  --light-color: #f8f9fa;
  --dark-color: #212529;
  --success-color: #4bb543;
  --error-color: #ff3333;
  --border-radius: 12px;
  --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  --transition: all 0.3s ease;
}

/* Reset et styles de base */


body {
  font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
  line-height: 1.6;
  color: var(--dark-color);
  background-color: #f5f7ff;
}

a {
  text-decoration: none;
  color: var(--primary-color);
  transition: var(--transition);
}

a:hover {
  color: var(--secondary-color);
}

h1, h2, h3 {
  margin-bottom: 1rem;
  color: var(--dark-color);
}

p {
  margin-bottom: 1rem;
}

/* Layout */
.main-wrapper {
  width: 120%;
  max-width: 1400px;
  margin: 2rem auto;
  padding: 150px 20px;
 
}

.main-container {
  display: flex;
  flex-direction: row;
  gap: 30px;
}

.main-left {
  flex: 3;
  padding: 30px;
  background: #fff;
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  transition: var(--transition);
}

.main-right {
  flex: 1;
  padding: 25px;
  background: #fff;
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  min-width: 380px;
  position: sticky;
  top: 20px;
  height: fit-content;
}

/* Back link */
.back-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 1.5rem;
  padding: 8px 12px;
  background: var(--light-color);
  border-radius: 6px;
  font-weight: 500;
}

.back-link:hover {
  background: #e9ecef;
}

/* Profile styles */
.profile-detail {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.profile-image {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: var(--border-radius);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.contact-info {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin: 1rem 0;
}

.contact-info p {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  background: var(--light-color);
  border-radius: 50px;
  font-size: 0.95rem;
}

/* Review form */
.review-form {
  margin: 2rem 0;
  padding: 2rem;
  background: #f8f9fa;
  border-radius: var(--border-radius);
}

.review-form h3 {
  margin-bottom: 1.5rem;
  color: var(--primary-color);
}

.review-form input,
.review-form select,
.review-form textarea {
  width: 100%;
  padding: 12px 16px;
  margin-bottom: 1rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  transition: var(--transition);
}

.review-form input:focus,
.review-form select:focus,
.review-form textarea:focus {
  outline: none;
  border-color: var(--accent-color);
  box-shadow: 0 0 0 3px rgba(72, 149, 239, 0.2);
}

.review-form textarea {
  min-height: 120px;
  resize: vertical;
}

.review-form button {
  background: var(--primary-color);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: var(--transition);
  width: 100%;
}

.review-form button:hover {
  background: var(--secondary-color);
  transform: translateY(-2px);
}

/* Reviews section */
.reviews-section {
  margin-top: 2rem;
}

.review-card {
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  background: white;
  border-radius: var(--border-radius);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  border-left: 4px solid var(--accent-color);
  transition: var(--transition);
}

.review-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
}

.review-card p:first-child {
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 0.5rem;
}

.review-card p:nth-child(2) {
  color: #ffc107;
  font-size: 1.2rem;
  margin-bottom: 1rem;
}

/* Artisans list */
.artisans-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 25px;
  margin-top: 2rem;
}

.artisan-card {
  padding: 1.5rem;
  background: white;
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  transition: var(--transition);
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
}

.artisan-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.artisan-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 1rem;
}

.artisan-card h3 a {
  color: var(--dark-color);
  transition: var(--transition);
}

.artisan-card h3 a:hover {
  color: var(--primary-color);
}

.rating {
  color: #ffc107;
  font-size: 1.1rem;
  font-weight: 600;
}
.artisans-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.artisan-card {
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 12px;
  background-color: #f9f9f9;
  text-align: center;
  height: 300px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
  transition: transform 0.2s ease-in-out;
}

.artisan-card:hover {
  transform: scale(1.02);
}

.artisan-card img {
  width: 100%;
  height: 120px;
  object-fit: cover;
  border-radius: 6px;
}

.artisan-card h3 {
  font-size: 16px;
  margin: 10px 0 5px;
}

.artisan-card p {
  font-size: 14px;
  margin: 4px 0;
}



/* PROFIL ARTISAN - DÉTAIL AVEC IMAGE À GAUCHE */
.profile-detail {
  display: flex;
  flex-direction: column;
  gap: 20px;
  max-width: 1000px;
  margin: 40px auto;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  background: #fff;
  font-family: 'Segoe UI', sans-serif;
}

.profile-header {
  display: flex;
  gap: 30px;
  align-items: flex-start;
}

.profile-header .main-image {
  width: 300px;
  height: 350px; /* <-- fixe la hauteur */
  object-fit: cover; /* centre et rogne proprement si nécessaire */
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}


.profile-header h2 {
  margin-top: 0;
}

.profile-header + h2 {
  display: none; /* évite le doublon si h2 est en dehors */
}

.profile-header + div {
  flex: 1;
}

.profile-header ~ h2,
.profile-header ~ p,
.profile-header ~ .contact-info,
.profile-header ~ .description {
  margin: 5px 0;
}



.gallery {
  margin-top: 20px;
  display: flex;
  gap: 12px;
  overflow-x: auto;
  padding-top: 10px;
  border-top: 1px solid #eee;
}

.gallery img.secondary-image {
  width: 170px;
  height: 130px;
  object-fit: cover;
  border-radius: 8px;
  transition: transform 0.3s ease;
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.gallery img.secondary-image:hover {
  transform: scale(1.05);
}

.artisan-details {
  padding: 20px;
  border-radius: 12px;
  background-color: #f9f9f9;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
  font-family: 'Segoe UI', sans-serif;
  color: #333;
}

.detail-line {
  font-size: 16px;
  margin-bottom: 10px;
}

.contact-info {
  margin-top: 15px;
  padding: 10px 0;
  border-top: 1px solid #ddd;
}

.contact-info p {
  margin: 5px 0;
  font-size: 15px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.contact-info i {
  color: #007BFF;
}

.contact-info a {
  color: #007BFF;
  text-decoration: none;
}

.contact-info a:hover {
  text-decoration: underline;
}

.description-box {
  margin-top: 20px;
  padding: 15px;
  background-color: #fff;
  border-left: 4px solid #007BFF;
  border-radius: 8px;
}

.description-box h3 {
  margin-top: 0;
  margin-bottom: 10px;
  font-size: 18px;
  color: #007BFF;
}

.description-box p {
  font-size: 15px;
  line-height: 1.6;
}


/* Filter sidebar */
.main-right h3 {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 1.5rem;
  color: var(--primary-color);
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.form-group select,
.form-group input {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  transition: var(--transition);
}

.form-group select:focus,
.form-group input:focus {
  outline: none;
  border-color: var(--accent-color);
  box-shadow: 0 0 0 3px rgba(72, 149, 239, 0.2);
}

.main-right button[type="submit"] {
  background: var(--primary-color);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: 600;
  transition: var(--transition);
  width: 100%;
  margin-bottom: 1rem;
}

.main-right button[type="submit"]:hover {
  background: var(--secondary-color);
  transform: translateY(-2px);
}

.reset-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 10px;
  background: #f8f9fa;
  border-radius: 8px;
  font-size: 0.9rem;
  transition: var(--transition);
}

.reset-button:hover {
  background: #e9ecef;
}
/* panneau au dessous de .main-right */
.facebook-section {
  margin-top: 2rem;
  max-height: 400px; /* hauteur visible, à adapter selon ton design */
  overflow-y: auto;
  padding-right: 10px;
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}


/* Facebook box */
.facebook-page-box {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 1.5rem;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.page-header {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 1rem;
}

.fb-logo {
  width: 50px;
  height: 50px;
  border-radius: 50%;
}

.page-info h4 {
  margin: 0;
  font-size: 1.2rem;
  color: #1877f2;
}

.page-info p {
  margin: 2px 0 0;
  font-size: 0.9rem;
  color: #555;
}

.page-description p {
  font-size: 1rem;
  color: #333;
  margin-bottom: 1.5rem;
}

.page-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.page-actions button,
.page-actions .visit-btn {
  border: none;
  padding: 10px 16px;
  border-radius: 6px;
  font-size: 0.95rem;
  cursor: pointer;
  transition: background 0.3s;
  display: flex;
  align-items: center;
  gap: 8px;
}

.comment-btn {
  background: #e4e6eb;
  color: #050505;
}

.share-btn {
  background: #d0ebff;
  color: #0b7285;
}

.visit-btn {
  background: #1877f2;
  color: white;
  text-decoration: none;
}

.page-actions button:hover,
.page-actions .visit-btn:hover {
  opacity: 0.9;
}

/* Horizontal Scroll Web Pages */
.webpages-carousel {
  margin-top: 2rem;
}

.webpages-carousel h4 {
  font-size: 1.1rem;
  margin-bottom: 1rem;
  color: #333;
}

.carousel-track {
  display: flex;
  gap: 1rem;
  overflow-x: auto;
  padding-bottom: 10px;
  scroll-snap-type: x mandatory;
}

.carousel-track::-webkit-scrollbar {
  height: 8px;
}
.carousel-track::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 4px;
}

.page-card {
  min-width: 200px;
  flex-shrink: 0;
  border: 1px solid #ddd;
  border-radius: 10px;
  overflow: hidden;
  background: #fff;
  text-align: center;
  scroll-snap-align: start;
  transition: transform 0.3s;
  text-decoration: none;
  color: #333;
}

.page-card img {
  width: 100%;
  height: 120px;
  object-fit: cover;
}

.page-card p {
  padding: 10px;
  font-size: 0.95rem;
}

.page-card:hover {
  transform: scale(1.03);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}



/* Messages */
.success-message {
  padding: 12px 16px;
  margin-bottom: 1.5rem;
  background: rgba(75, 181, 67, 0.1);
  border-left: 4px solid var(--success-color);
  border-radius: 4px;
  color: var(--success-color);
}

.error-message {
  padding: 12px 16px;
  margin-bottom: 1.5rem;
  background: rgba(255, 51, 51, 0.1);
  border-left: 4px solid var(--error-color);
  border-radius: 4px;
  color: var(--error-color);
}

/* Stars */
.stars {
  color: #ffc107;
  font-size: 1.2rem;
  letter-spacing: 2px;
}

/* Responsive */
@media (max-width: 992px) {
  .main-container {
    flex-direction: column;
  }
  
  .main-right {
    position: static;
    order: -1;
  }
  
  .artisans-list {
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  }
}

@media (max-width: 768px) {
  .main-left,
  .main-right {
    padding: 20px;
  }
  
  .review-form {
    padding: 1.5rem;
  }
}

@media (max-width: 576px) {
  .artisans-list {
    grid-template-columns: 1fr;
  }
  
  .contact-info {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .review-form input,
  .review-form select,
  .review-form textarea {
    padding: 10px 14px;
  }
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.artisan-card,
.review-card,
.profile-detail {
  animation: fadeIn 0.5s ease-out forwards;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: var(--accent-color);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: var(--primary-color);
}



.ad-popup {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.8);
  display: flex; align-items: center; justify-content: center;
  z-index: 9999;
}

.ad-content {
  background: #fff;
  padding: 2rem;
  max-width: 500px;
  text-align: center;
  border-radius: 10px;
  position: relative;
  animation: popup 0.4s ease-out;
}

.ad-content img {
  max-width: 100%;
  height: auto;
  margin-bottom: 1rem;
}

.ad-button {
  display: inline-block;
  margin-top: 1rem;
  padding: 0.5rem 1rem;
  background: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 5px;
}

.ad-close {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 24px;
  cursor: pointer;
}

@keyframes popup {
  from { transform: scale(0.7); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}





    </style>
</head>
<body>
<?php include 'header.php'; ?>
<?php

$adsQuery = $conn->query("SELECT * FROM ads WHERE is_active = 1 ORDER BY created_at DESC LIMIT 1");
$ad = $adsQuery->fetch_assoc();
if ($ad):
?>
  <div class="ad-popup" id="adPopup">
    <div class="ad-content">
      <span class="ad-close" onclick="document.getElementById('adPopup').style.display='none'">&times;</span>
      <?php if ($ad['image_path']): ?>
        <img src="<?= htmlspecialchars($ad['image_path']) ?>" alt="Annonce">
      <?php endif; ?>
      <h2><?= htmlspecialchars($ad['title']) ?></h2>
      <p><?= nl2br(htmlspecialchars($ad['content'])) ?></p>
      <?php if ($ad['link']): ?>
        <a href="<?= htmlspecialchars($ad['link']) ?>" class="ad-button" target="_blank">En savoir plus</a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<main class="main-wrapper">
  
  <div class="main-container">

    <!-- Panneau gauche (contenu principal) -->
    <section class="main-left">
      <?php if ($artisanId): ?>
        <!-- Affichage du profil artisan -->
        <?php
          $stmt = $conn->prepare("SELECT a.*, c.name AS category_name FROM artisans a JOIN categories c ON a.category_id = c.id WHERE a.id = ?");
          $stmt->bind_param("i", $artisanId);
          $stmt->execute();
          $result = $stmt->get_result();
          $artisan = $result->fetch_assoc();
        ?>

        <?php if ($artisan): ?>
          <a href="?<?= http_build_query(['category' => $categoryFilter, 'location' => $locationFilter]) ?>" class="back-link"><i class="fas fa-arrow-left"></i> Retour à la liste</a>

          <div class="profile-detail">
          <div class="profile-header">
  <img src="<?= $artisan['image_path'] ?>" class="main-image" alt="Image principale">
  <div class="artisan-details">

  <p class="detail-line"><strong>Catégorie :</strong> <?= htmlspecialchars($artisan['category_name']) ?></p>
  <p class="detail-line"><strong>Lieu :</strong> <?= htmlspecialchars($artisan['location']) ?></p>

  <div class="contact-info">
    <?php if ($artisan['phone']): ?>
      <p><i class="fas fa-phone-alt"></i> <span><?= htmlspecialchars($artisan['phone']) ?></span></p>
    <?php endif; ?>
    <?php if ($artisan['email']): ?>
      <p><i class="fas fa-envelope"></i> <a href="mailto:<?= htmlspecialchars($artisan['email']) ?>"><?= htmlspecialchars($artisan['email']) ?></a></p>
    <?php endif; ?>
  </div>

  <?php if ($artisan['description']): ?>
    <div class="description-box">
      <h3>Description</h3>
      <p><?= nl2br(htmlspecialchars($artisan['description'])) ?></p>
    </div>
  <?php endif; ?>

</div>


</div>

<h2><?= htmlspecialchars($artisan['name']) ?></h2>

<div class="gallery">
  <?php foreach ($images as $img): ?>
    <img src="<?= $img ?>" class="secondary-image" alt="Image secondaire">
  <?php endforeach; ?>
</div>

          
            
          

            <div class="review-form">
              <h3>Laisser un avis</h3>
              <?php if (isset($successMessage)): ?><div class="success-message"><?= $successMessage ?></div><?php endif; ?>
              <?php if (isset($errorMessage)): ?><div class="error-message"><?= $errorMessage ?></div><?php endif; ?>
              <form method="POST">
                <input type="hidden" name="artisan_id" value="<?= $artisanId ?>">
                <input type="text" name="client_name" placeholder="Votre nom" required>
                <input type="text" name="client_phone" placeholder="Téléphone" required>
                <input type="email" name="client_email" placeholder="Email" required>
                <select name="rating" required>
                  <option value="5">★★★★★</option>
                  <option value="4">★★★★☆</option>
                  <option value="3">★★★☆☆</option>
                  <option value="2">★★☆☆☆</option>
                  <option value="1">★☆☆☆☆</option>
                </select>
                <textarea name="comment" placeholder="Commentaire..."></textarea>
                <button type="submit" name="submit_review">Envoyer</button>
              </form>
            </div>

            <div class="reviews-section">
              <h3>Avis clients</h3>
              <?php
              $reviewsStmt = $conn->prepare("SELECT * FROM reviews WHERE artisan_id = ? ORDER BY created_at DESC LIMIT 10");
              $reviewsStmt->bind_param("i", $artisanId);
              $reviewsStmt->execute();
              $reviews = $reviewsStmt->get_result();
              ?>
              <?php if ($reviews->num_rows > 0): ?>
                <?php while ($review = $reviews->fetch_assoc()): ?>
                  <div class="review-card">
                    <p><strong><?= htmlspecialchars($review['client_name']) ?></strong> - <?= date('d/m/Y', strtotime($review['created_at'])) ?></p>
                    <p><?= renderStars($review['rating']) ?></p>
                    <?php if ($review['comment']): ?><p><?= nl2br(htmlspecialchars($review['comment'])) ?></p><?php endif; ?>
                  </div>
                <?php endwhile; ?>
              <?php else: ?>
                <p>Aucun avis pour cet artisan.</p>
              <?php endif; ?>
            </div>

          </div>
        <?php else: ?>
          <p class="error-message">Artisan introuvable.</p>
        <?php endif; ?>

      <?php else: ?>
        <!-- Liste des artisans -->
        <h1>Liste des Artisans</h1>
        <?php
          $sql = "SELECT a.*, c.name AS category_name FROM artisans a 
                  JOIN categories c ON a.category_id = c.id WHERE 1=1";
          if ($categoryFilter) $sql .= " AND a.category_id = $categoryFilter";
          if ($locationFilter) $sql .= " AND a.location LIKE '%$locationFilter%'";
          $artisans = $conn->query($sql);
        ?>

        <?php if ($artisans->num_rows > 0): ?>
          <div class="artisans-list">
            <?php while ($artisan = $artisans->fetch_assoc()): ?>
              <div class="artisan-card">
                <?php if ($artisan['image_path']): ?>
                  <img src="<?= htmlspecialchars($artisan['image_path']) ?>" alt="<?= htmlspecialchars($artisan['name']) ?>">
                <?php endif; ?>
                <h3>
                  <a href="?<?= http_build_query(['id' => $artisan['id'], 'category' => $categoryFilter, 'location' => $locationFilter]) ?>">
                    <?= htmlspecialchars($artisan['name']) ?>
                  </a>
                </h3>
                <p><strong>Catégorie :</strong> <?= htmlspecialchars($artisan['category_name']) ?></p>
                <p><strong>Lieu :</strong> <?= htmlspecialchars($artisan['location']) ?></p>
                <?php if ($artisan['rating']): ?>
                  <div class="rating"><?= renderStars($artisan['rating']) ?> (<?= number_format($artisan['rating'], 1) ?>/5)</div>
                <?php else: ?>
                  <p>Aucun avis</p>
                <?php endif; ?>
              </div>
            <?php endwhile; ?>
          </div>
        <?php else: ?>
          <p class="error-message">Aucun artisan trouvé.</p>
        <?php endif; ?>
      <?php endif; ?>
    </section>

    <!-- Panneau droit (filtres) -->
    <aside class="main-right">
      <h3><i class="fas fa-filter"></i> Filtres</h3>
      <form method="GET" action="">
        <div class="form-group">
          <label for="category">Catégorie</label>
          <select id="category" name="category">
            <option value="">Toutes</option>
            <?php
            $categories = $conn->query("SELECT id, name FROM categories");
            while ($cat = $categories->fetch_assoc()) {
              $selected = ($categoryFilter == $cat['id']) ? 'selected' : '';
              echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
            }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label for="location">Lieu</label>
          <input type="text" id="location" name="location" value="<?= htmlspecialchars($locationFilter ?? '') ?>" placeholder="Ville, quartier...">
        </div>
        <button type="submit">Appliquer</button>
        <?php if ($categoryFilter || $locationFilter): ?>
          <a href="?" class="reset-button"><i class="fas fa-times"></i> Réinitialiser</a>
        <?php endif; ?>
      </form>
      <hr style="color: #007bff;">
      <div class="facebook-section">
  <!-- Section 1: Facebook -->
  <div class="facebook-page-box">
    <div class="page-header">
      <img src="images/facebook-logo.png" alt="Facebook Logo" class="fb-logo">
      <div class="page-info">
        <h4>Global Media Mali</h4>
        <p>Votre centre de communication</p>
      </div>
    </div>
    <div class="page-description">
      <p>Suivez-nous sur Facebook pour ne rien manquer ! Offres exclusives, nouveautés, événements, et bien plus encore vous attendent. 🎉</p>
    </div>
    <div class="page-actions">
      <button class="comment-btn"><i class="fas fa-comment-dots"></i> Commenter</button>
      <button class="share-btn"><i class="fas fa-share"></i> Partager</button>
      <a href="https://web.facebook.com/profile.php?id=100088220357193" target="_blank" class="visit-btn">
        <i class="fas fa-external-link-alt"></i> Visiter la page
      </a>
    </div>
  </div>

  <!-- Section 2: Lien vers site partenaire 1 -->
  <div class="facebook-page-box">
    <div class="page-header">
      <img src="images/partner1-logo.png" alt="Logo Partenaire 1" class="fb-logo">
      <div class="page-info">
        <h4>Partenaire 1</h4>
        <p>@partenaire1 · Services numériques</p>
      </div>
    </div>
    <div class="page-description">
      <p>Découvrez nos services innovants pour booster votre entreprise en ligne.</p>
    </div>
    <div class="page-actions">
    <button class="comment-btn"><i class="fas fa-comment-dots"></i> Commenter</button>
    <button class="share-btn"><i class="fas fa-share"></i> Partager</button>
      <a href="https://www.partenaire1.com" target="_blank" class="visit-btn">
        <i class="fas fa-external-link-alt"></i> Visiter le site
      </a>
    </div>
  </div>

  <!-- Section 3: Lien vers site partenaire 2 -->
  <div class="facebook-page-box">
    <div class="page-header">
      <img src="images/partner2-logo.png" alt="Logo Partenaire 2" class="fb-logo">
      <div class="page-info">
        <h4>Partenaire 2</h4>
        <p>@partenaire2 · Plateforme e-commerce</p>
      </div>
    </div>
    <div class="page-description">
      <p>Vendez vos produits facilement grâce à notre plateforme tout-en-un.</p>
    </div>
    <div class="page-actions">
    <button class="comment-btn"><i class="fas fa-comment-dots"></i> Commenter</button>
    <button class="share-btn"><i class="fas fa-share"></i> Partager</button>
      <a href="https://www.partenaire2.com" target="_blank" class="visit-btn">
        <i class="fas fa-external-link-alt"></i> Visiter le site
      </a>
    </div>
  </div>
</div>


  <!-- Autres pages à défiler -->
  <div class="webpages-carousel">
    <h4>Autres pages à découvrir</h4>
    <div class="carousel-track">
      <a href="https://example.com/page1" target="_blank" class="page-card">
        <img src="images/page1.jpg" alt="Page 1">
        <p>Page partenaire 1</p>
      </a>
      <a href="https://example.com/page2" target="_blank" class="page-card">
        <img src="images/page2.jpg" alt="Page 2">
        <p>Page partenaire 2</p>
      </a>
      <a href="https://example.com/page3" target="_blank" class="page-card">
        <img src="images/page3.jpg" alt="Page 3">
        <p>Page partenaire 3</p>
      </a>
      <!-- Ajoute autant de cartes que tu veux -->
    </div>
  </div>
</div>


    </aside>

  </div>
  
</main>
<?php include 'footer.php'; ?>
</body>
</html>