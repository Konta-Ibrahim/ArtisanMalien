<?php
// Détection de la page active pour la navigation
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin | <?php echo ucfirst(str_replace('.php', '', $current_page)); ?></title>
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.ico" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS Personnalisé -->
    <link rel="stylesheet" href="admin-navbar.css">
</head>
<body>
    <!-- Header Navigation -->
    <header class="admin-header">
        <div class="header-left">
            <button id="sidebarToggle" class="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher...">
            </div>
        </div>
        
        <div class="header-right">
            <div class="header-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div class="header-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="header-icon">
                <i class="fas fa-cog"></i>
            </div>
            
            <div class="user-dropdown">
                <img src="images/avatar.jpg" alt="User" class="user-avatar">
                <span class="user-name">Admin</span>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </header>

    <!-- Navigation Principale -->
    <nav class="admin-nav">
        <ul class="nav-links">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de bord</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="artisans.php" class="nav-link <?php echo $current_page === 'artisans.php' ? 'active' : ''; ?>">
                    <i class="fas fa-hammer"></i>
                    <span>Artisans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="categories.php" class="nav-link <?php echo $current_page === 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Catégories</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="admin_add_product.php" class="nav-link">
                    <i class="fas fa-users-cog"></i>
                    <span>Artisans-produits</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <script src="admin-navbar.js"></script>
</body>
</html>