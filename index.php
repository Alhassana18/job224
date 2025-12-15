<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Style.css -->
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <!-- Navigation -->

        <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-tools me-2"></i> ArtisansPro - Trouvez votre homme de métier
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="offres.php">Appels d'offres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="artisans.php">Artisans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=products">Boutique</a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=admin">
                            <i class="fas fa-cogs me-1"></i>Admin
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex">
                    <?php
                    // Simulation de session utilisateur
                    if (isset($_SESSION['user_id'])) {
                        // Utilisateur connecté
                        echo '
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <img src="'.$_SESSION['user_photo'].'" class="user-avatar me-2" alt="Photo de profil">
                                '.$_SESSION['user_firstname'].' '.$_SESSION['user_lastname'].'
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</a></li>
                                <li><a class="dropdown-item" href="index.php?page=profile"><i class="fas fa-user me-2"></i>Mon profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                            </ul>
                        </div>';
                    } else {
                        // Utilisateur non connecté
                        echo '
                        <a href="login.php" class="btn btn-outline-primary me-2">Connexion</a>
                        <a href="register.php" class="btn btn-primary">Inscription</a>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </nav>

        <!-- Contenu principal -->
    <div class="container">
        <?php
        // Gestion des différentes pages
        $page = isset($_GET['page']) ? $_GET['page'] : 'home';
        
        switch($page) {
            case 'home':
                include 'home.php';
                break;
            case 'login':
                include 'login.php';
                break;
            case 'register':
                include 'register.php';
                break;
            case 'dashboard':
                include 'dashboard.php';
                break;
            case 'profile':
                if (file_exists('profile.php')) { include 'profile.php'; } else { echo '<div class="container my-5"><div class="alert alert-warning">Page profil non disponible.</div></div>'; }
                break;
            case 'artisan_profile':
                if (file_exists('artisan_profile.php')) { 
                    include 'artisan_profile.php'; 
                } else { 
                    echo '<div class="container my-5"><div class="alert alert-warning">Page profil artisan en cours de développement.</div></div>'; 
                }
                break;
            case 'offres':
                include 'offres.php';
                break;
            case 'artisans':
                include 'artisans.php';
                break;
            case 'products':
                if (file_exists('products.php')) { 
                    include 'products.php'; 
                } else { 
                    echo '<div class="container my-5"><div class="alert alert-warning">Page boutique en cours de développement.</div></div>'; 
                }
                break;
            case 'admin':
                if (file_exists('admin.php')) { 
                    include 'admin.php'; 
                } else { 
                    echo '<div class="container my-5"><div class="alert alert-warning">Page administration en cours de développement.</div></div>'; 
                }
                break;
            default:
                include 'home.php';
        }
        ?>
    </div>

    <!-- Footer -->
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Artisans & Employeurs</h5>
                    <p>La plateforme qui connecte les artisans et les employeurs pour des projets réussis.</p>
                </div>
                <div class="col-md-4">
                    <h5>Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Accueil</a></li>
                        <li><a href="offres.php" class="text-white">Appels d'offres</a></li>
                        <li><a href="artisans.php" class="text-white">Artisans</a></li>
                        <li><a href="index.php?page=products" class="text-white">Boutique</a></li>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li><a href="index.php?page=admin" class="text-white">Administration</a></li>
                        <?php endif; ?>
                        <li><a href="register.php" class="text-white">Inscription</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i>mamadoumouctar.1996@gmail.com</li>
                        <li><i class="fas fa-phone me-2"></i>+224 628459670</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i>Daka, Labé</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>copyright @ 2025 coding Peulh. All right reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>