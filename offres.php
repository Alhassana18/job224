<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appels d'offres - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Le CSS complet fourni ci-dessus */
        /* Styles pour la page des appels d'offres */
.page-header {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    padding: 3rem 0;
    margin-bottom: 2rem;
    border-radius: 0 0 20px 20px;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffffff" opacity="0.1"><polygon points="1000,100 1000,0 0,100"/></svg>');
    background-size: cover;
}

.page-title {
    font-weight: 800;
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.page-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    font-weight: 300;
}

/* Bouton de retour */
.btn-back {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 50px;
    padding: 0.6rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
}

.btn-back::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-back:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
    transform: translateX(-5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-back:hover::before {
    left: 100%;
}

.btn-back:active {
    transform: translateX(-2px);
}

/* Barre de recherche et filtres */
.search-filter-container {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
    border: 1px solid #f0f0f0;
}

.input-group {
    position: relative;
}

.form-control.search-input {
    border: 2px solid #e9ecef;
    border-radius: 12px 0 0 12px;
    padding: 0.85rem 1.2rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    border-right: none;
}

.form-control.search-input:focus {
    border-color: #3498db;
    background: white;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
    z-index: 3;
}

.btn-search {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: 2px solid #3498db;
    border-radius: 0 12px 12px 0;
    color: white;
    padding: 0.85rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-search::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-search:hover {
    background: linear-gradient(135deg, #2980b9, #3498db);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.btn-search:hover::before {
    left: 100%;
}

.form-select.filter-select {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 0.85rem 1.2rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
    cursor: pointer;
    height: auto;
}

.form-select.filter-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
    background: white;
}

/* Cartes d'appels d'offres */
.offer-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
    background: white;
    position: relative;
    overflow: hidden;
    border-left: 5px solid #3498db;
}

.offer-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.05), transparent);
    transition: left 0.6s ease;
}

.offer-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.offer-card:hover::before {
    left: 100%;
}

.offer-card .card-body {
    padding: 1.8rem;
    position: relative;
    z-index: 2;
}

.card-title {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 1rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card-text {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.card-text i {
    color: #3498db;
    width: 16px;
}

/* Badges de catégorie */
.badge {
    padding: 0.5rem 0.8rem;
    font-weight: 600;
    font-size: 0.75rem;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge.bg-primary {
    background: linear-gradient(135deg, #3498db, #2980b9) !important;
}

.badge.bg-success {
    background: linear-gradient(135deg, #27ae60, #229954) !important;
}

.badge.bg-warning {
    background: linear-gradient(135deg, #f39c12, #e67e22) !important;
}

.badge.bg-info {
    background: linear-gradient(135deg, #17a2b8, #138496) !important;
}

/* Informations supplémentaires */
.offer-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
}

.offer-date {
    color: #6c757d;
    font-size: 0.85rem;
    font-weight: 500;
}

.offer-budget {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.85rem;
}

/* Pagination */
.pagination-container {
    margin-top: 3rem;
}

.pagination {
    gap: 0.5rem;
}

.page-link {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    color: #6c757d;
    font-weight: 600;
    transition: all 0.3s ease;
    background: white;
}

.page-link:hover {
    border-color: #3498db;
    color: #3498db;
    background: #f8f9fa;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border-color: #3498db;
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    color: #6c757d;
    border-color: #e9ecef;
    opacity: 0.6;
}

/* Indicateur de résultats */
.results-info {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid #3498db;
}

.results-count {
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}

/* États vides */
.no-results {
    text-align: center;
    padding: 4rem 2rem;
    color: #6c757d;
}

.no-results-icon {
    font-size: 4rem;
    color: #bdc3c7;
    margin-bottom: 1.5rem;
}

.no-results h4 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

/* Animation des cartes */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.offer-card {
    animation: fadeInUp 0.6s ease-out;
}

/* Styles responsifs */
@media (max-width: 768px) {
    .page-header {
        padding: 2rem 0;
        border-radius: 0 0 15px 15px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .search-filter-container {
        padding: 1.5rem;
    }
    
    .offer-card .card-body {
        padding: 1.5rem;
    }
    
    .card-title {
        font-size: 1.2rem;
    }
    
    .offer-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .btn-back {
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .page-header {
        padding: 1.5rem 0;
    }
    
    .page-title {
        font-size: 1.75rem;
    }
    
    .search-filter-container {
        padding: 1rem;
    }
    
    .form-control.search-input,
    .form-select.filter-select {
        padding: 0.75rem 1rem;
    }
    
    .btn-search {
        padding: 0.75rem 1.2rem;
    }
    
    .offer-card .card-body {
        padding: 1.2rem;
    }
}

/* Loading state */
.loading-offers {
    opacity: 0.6;
    pointer-events: none;
}

.loading-spinner {
    text-align: center;
    padding: 3rem;
}

/* Filtres avancés */
.advanced-filters {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #f0f0f0;
}

.filter-section {
    margin-bottom: 1.5rem;
}

.filter-section:last-child {
    margin-bottom: 0;
}

.filter-title {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
}

.filter-title i {
    color: #3498db;
    margin-right: 0.5rem;
}

.filter-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.filter-tag {
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    font-weight: 500;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-tag:hover {
    border-color: #3498db;
    color: #3498db;
}

.filter-tag.active {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border-color: #3498db;
    color: white;
}

/* Modal styles */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.modal-header {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    border-radius: 15px 15px 0 0;
    padding: 1.5rem;
    border-bottom: none;
}

.modal-title {
    font-weight: 700;
}

.modal-body {
    padding: 2rem;
}

.modal-footer {
    border-top: 1px solid #e9ecef;
    padding: 1.5rem;
    border-radius: 0 0 15px 15px;
}

.btn-close {
    filter: invert(1);
}

/* Form styles */
.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
}

/* Offer details styles */
.offer-detail-item {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #f0f0f0;
}

.offer-detail-item:last-child {
    margin-bottom: 0;
    border-bottom: none;
}

.offer-detail-label {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.offer-detail-value {
    color: #6c757d;
    line-height: 1.6;
}
    </style>
</head>
<body>
    <!-- En-tête de page -->
    <header class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-3">
                        <a href="index.php" class="btn btn-back me-3">
                            <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
                        </a>
                        <h1 class="page-title mb-0">Appels d'offres</h1>
                    </div>
                    <p class="page-subtitle mb-0">
                        Trouvez des projets correspondant à vos compétences et à votre localisation
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-inline-block bg-white bg-opacity-20 rounded-pill px-3 py-1">
                        <small class="text-white">
                            <i class="fas fa-bell me-1"></i>
                            <span id="newOffersCount">3</span> nouvelles offres aujourd'hui
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Barre de recherche et filtres -->
        <div class="search-filter-container">
            <div class="row align-items-end">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label class="form-label fw-bold">
                        <i class="fas fa-search me-2 text-primary"></i>Rechercher un appel d'offres
                    </label>
                    <div class="input-group">
                        <input type="text" class="form-control search-input" 
                               placeholder="Ex: Rénovation salle de bain, Paris...">
                        <button class="btn btn-search" type="button" id="searchButton">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label fw-bold">
                        <i class="fas fa-filter me-2 text-primary"></i>Métier
                    </label>
                    <select class="form-select filter-select" id="professionFilter">
                        <option selected>Tous les métiers</option>
                        <option>Plomberie</option>
                        <option>Électricité</option>
                        <option>Peinture</option>
                        <option>Maçonnerie</option>
                        <option>Menuiserie</option>
                        <option>Carrelage</option>
                        <option>Couverture</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>Localisation
                    </label>
                    <select class="form-select filter-select" id="locationFilter">
                        <option selected>Toutes les localités</option>
                        <option>Pounthioum</option>
                        <option>Madina</option>
                        <option>Koulidara</option>
                        <option>Companyan</option>
                        <option>Fady</option>
                        <option>Mosquée</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Informations sur les résultats -->
        <div class="results-info">
            <p class="results-count mb-0">
                <i class="fas fa-list me-2 text-primary"></i>
                <span id="offersCount">4</span> appels d'offres trouvés
            </p>
        </div>

        <!-- Grille des appels d'offres -->
        <div class="row" id="offersGrid">
            <!-- Offre 1 -->
            <div class="col-xl-6 mb-4">
                <div class="card offer-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Rénovation salle de bain complète</h5>
                            <span class="offer-budget">1500-2500gnf</span>
                        </div>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Poreko</strong>
                        </p>
                        <p class="card-text">
                            Rénovation complète d'une salle de bain de 8m². Remplacement carrelage, sanitaire et plomberie. 
                            Travaux à réaliser dans les 2 semaines.
                        </p>
                        <div class="offer-meta">
                            <small class="offer-date">
                                <i class="fas fa-clock me-1"></i>Publié il y a 2 heures
                            </small>
                            <div>
                                <span class="badge bg-primary me-1">Plomberie</span>
                                <span class="badge bg-success">Carrelage</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm me-2 view-details-btn" data-offer-id="1">
                                <i class="fas fa-eye me-1"></i>Voir les détails
                            </button>
                            <button class="btn btn-primary btn-sm apply-btn" data-offer-id="1">
                                <i class="fas fa-paper-plane me-1"></i>Postuler
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Offre 2 -->
            <div class="col-xl-6 mb-4">
                <div class="card offer-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Installation prises électriques</h5>
                            <span class="offer-budget">500-800gnf</span>
                        </div>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Diayabhé</strong>
                        </p>
                        <p class="card-text">
                            Installation de 15 prises électriques dans un appartement neuf de 70m². 
                            Conformité aux normes électriques requise.
                        </p>
                        <div class="offer-meta">
                            <small class="offer-date">
                                <i class="fas fa-clock me-1"></i>Publié il y a 5 heures
                            </small>
                            <div>
                                <span class="badge bg-primary">Électricité</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm me-2 view-details-btn" data-offer-id="2">
                                <i class="fas fa-eye me-1"></i>Voir les détails
                            </button>
                            <button class="btn btn-primary btn-sm apply-btn" data-offer-id="2">
                                <i class="fas fa-paper-plane me-1"></i>Postuler
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Offre 3 -->
            <div class="col-xl-6 mb-4">
                <div class="card offer-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Peinture façade maison</h5>
                            <span class="offer-budget">2000-3000gnf</span>
                        </div>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Nadhel</strong>
                        </p>
                        <p class="card-text">
                            Peinture complète de la façade d'une maison individuelle. Surface environ 120m². 
                            Fourniture de l'échafaudage nécessaire.
                        </p>
                        <div class="offer-meta">
                            <small class="offer-date">
                                <i class="fas fa-clock me-1"></i>Publié il y a 1 jour
                            </small>
                            <div>
                                <span class="badge bg-success">Peinture</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm me-2 view-details-btn" data-offer-id="3">
                                <i class="fas fa-eye me-1"></i>Voir les détails
                            </button>
                            <button class="btn btn-primary btn-sm apply-btn" data-offer-id="3">
                                <i class="fas fa-paper-plane me-1"></i>Postuler
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Offre 4 -->
            <div class="col-xl-6 mb-4">
                <div class="card offer-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">Réparation toiture</h5>
                            <span class="offer-budget">1200-1800gnf</span>
                        </div>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Horé Saala</strong>
                        </p>
                        <p class="card-text">
                            Réparation partielle de toiture suite à intempéries. Remplacement de tuiles et étanchéité. 
                            Diagnostic préalable effectué.
                        </p>
                        <div class="offer-meta">
                            <small class="offer-date">
                                <i class="fas fa-clock me-1"></i>Publié il y a 2 jours
                            </small>
                            <div>
                                <span class="badge bg-warning">Couverture</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm me-2 view-details-btn" data-offer-id="4">
                                <i class="fas fa-eye me-1"></i>Voir les détails
                            </button>
                            <button class="btn btn-primary btn-sm apply-btn" data-offer-id="4">
                                <i class="fas fa-paper-plane me-1"></i>Postuler
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="pagination-container">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">
                        <i class="fas fa-chevron-left me-1"></i>Précédent
                    </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">
                        Suivant<i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Modal pour les détails de l'offre -->
    <div class="modal fade" id="offerDetailsModal" tabindex="-1" aria-labelledby="offerDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="offerDetailsModalLabel">Détails de l'appel d'offres</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="offerDetailsContent">
                    <!-- Les détails seront chargés ici dynamiquement -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="applyFromDetails">Postuler à cette offre</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour postuler -->
    <div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="applyModalLabel">Postuler à l'appel d'offres</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="applicationForm">
                        <div class="mb-3">
                            <label for="applicantName" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="applicantName" required>
                        </div>
                        <div class="mb-3">
                            <label for="applicantEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="applicantEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="applicantPhone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="applicantPhone" required>
                        </div>
                        <div class="mb-3">
                            <label for="proposedBudget" class="form-label">Budget proposé (fcfa)</label>
                            <input type="number" class="form-control" id="proposedBudget" required>
                        </div>
                        <div class="mb-3">
                            <label for="proposalDetails" class="form-label">Détails de votre proposition</label>
                            <textarea class="form-control" id="proposalDetails" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="fileUpload" class="form-label">Joindre un fichier (CV, portfolio, etc.)</label>
                            <input type="file" class="form-control" id="fileUpload">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="submitApplication">Soumettre ma candidature</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // JavaScript pour les fonctionnalités interactives
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const searchButton = document.getElementById('searchButton');
            const professionFilter = document.getElementById('professionFilter');
            const locationFilter = document.getElementById('locationFilter');
            const offersGrid = document.getElementById('offersGrid');
            const offerDetailsModal = new bootstrap.Modal(document.getElementById('offerDetailsModal'));
            const applyModal = new bootstrap.Modal(document.getElementById('applyModal'));
            let currentOfferId = null;
            
            // Données des offres pour les détails
            const offersData = {
                1: {
                    title: "Rénovation salle de bain complète",
                    location: "Poreko",
                    budget: "1500-2500fcfa",
                    categories: ["Plomberie", "Carrelage"],
                    description: "Rénovation complète d'une salle de bain de 8m². Remplacement carrelage, sanitaire et plomberie. Travaux à réaliser dans les 2 semaines.",
                    details: "Le client souhaite une rénovation complète de sa salle de bain. Les travaux incluent : démolition des anciens éléments, installation de nouveaux carrelages muraux et au sol, pose d'une nouvelle baignoire, d'un lavabo et de WC, installation d'une nouvelle robinetterie et mise aux normes de la plomberie. Le matériel peut être fourni par le client ou proposé par l'artisan.",
                    deadline: "15 jours",
                    contact: "M. Diallo - 77 123 45 67",
                    published: "Il y a 2 heures"
                },
                2: {
                    title: "Installation prises électriques",
                    location: "Diayabhé",
                    budget: "500-800fcfa",
                    categories: ["Électricité"],
                    description: "Installation de 15 prises électriques dans un appartement neuf de 70m². Conformité aux normes électriques requise.",
                    details: "Installation complète du réseau électrique pour un appartement neuf. Les prises doivent être réparties dans toutes les pièces selon le plan fourni. Tous les travaux doivent être conformes aux normes électriques en vigueur. L'artisan doit fournir le matériel nécessaire (prises, câbles, gaines, etc.).",
                    deadline: "1 semaine",
                    contact: "Mme. Sow - 76 234 56 78",
                    published: "Il y a 5 heures"
                },
                3: {
                    title: "Peinture façade maison",
                    location: "Nadhel",
                    budget: "2000-3000fcfa",
                    categories: ["Peinture"],
                    description: "Peinture complète de la façade d'une maison individuelle. Surface environ 120m². Fourniture de l'échafaudage nécessaire.",
                    details: "Rénovation de la façade d'une maison individuelle. Les travaux incluent : nettoyage de la façade, réparation des fissures si nécessaire, application d'un primaire d'accrochage et de deux couches de peinture façade. L'échafaudage doit être fourni par l'artisan. Le client fournira la peinture de son choix.",
                    deadline: "3 semaines",
                    contact: "M. Diop - 70 345 67 89",
                    published: "Il y a 1 jour"
                },
                4: {
                    title: "Réparation toiture",
                    location: "Horé Saala",
                    budget: "1200-1800fcfa",
                    categories: ["Couverture"],
                    description: "Réparation partielle de toiture suite à intempéries. Remplacement de tuiles et étanchéité. Diagnostic préalable effectué.",
                    details: "Suite à de fortes intempéries, une partie de la toiture a été endommagée. Les travaux consistent à : remplacer les tuiles cassées, vérifier l'état de la charpente, appliquer un produit d'étanchéité sur les zones concernées. Un diagnostic préalable a identifié les zones à traiter.",
                    deadline: "10 jours",
                    contact: "M. Ndiaye - 78 456 78 90",
                    published: "Il y a 2 jours"
                }
            };
            
            // Recherche en temps réel
            searchInput.addEventListener('input', performSearch);
            searchButton.addEventListener('click', performSearch);
            professionFilter.addEventListener('change', performSearch);
            locationFilter.addEventListener('change', performSearch);
            
            // Utilisation de la délégation d'événements pour les boutons
            offersGrid.addEventListener('click', function(e) {
                // Bouton "Voir les détails"
                if (e.target.classList.contains('view-details-btn') || e.target.closest('.view-details-btn')) {
                    const button = e.target.classList.contains('view-details-btn') ? e.target : e.target.closest('.view-details-btn');
                    const offerId = button.getAttribute('data-offer-id');
                    showOfferDetails(offerId);
                }
                
                // Bouton "Postuler"
                if (e.target.classList.contains('apply-btn') || e.target.closest('.apply-btn')) {
                    const button = e.target.classList.contains('apply-btn') ? e.target : e.target.closest('.apply-btn');
                    const offerId = button.getAttribute('data-offer-id');
                    showApplyForm(offerId);
                }
            });
            
            // Bouton "Postuler" depuis les détails
            document.getElementById('applyFromDetails').addEventListener('click', function() {
                if (currentOfferId) {
                    offerDetailsModal.hide();
                    showApplyForm(currentOfferId);
                }
            });
            
            // Soumission du formulaire de candidature
            document.getElementById('submitApplication').addEventListener('click', function() {
                submitApplication();
            });
            
            function performSearch() {
                const searchTerm = searchInput.value.toLowerCase();
                const profession = professionFilter.value;
                const location = locationFilter.value;
                
                const offers = offersGrid.querySelectorAll('.col-xl-6');
                let visibleCount = 0;
                
                offers.forEach(offer => {
                    const title = offer.querySelector('.card-title').textContent.toLowerCase();
                    const description = offer.querySelector('.card-text').textContent.toLowerCase();
                    const locationText = offer.querySelector('.card-text strong').textContent.toLowerCase();
                    const badges = Array.from(offer.querySelectorAll('.badge')).map(badge => badge.textContent);
                    
                    const matchesSearch = !searchTerm || 
                        title.includes(searchTerm) || 
                        description.includes(searchTerm);
                    
                    const matchesProfession = profession === 'Tous les métiers' || 
                        badges.includes(profession);
                    
                    const matchesLocation = location === 'Toutes les localités' || 
                        locationText.includes(location.toLowerCase());
                    
                    if (matchesSearch && matchesProfession && matchesLocation) {
                        offer.style.display = 'block';
                        visibleCount++;
                        // Animation d'apparition
                        offer.style.animation = 'fadeInUp 0.5s ease-out';
                    } else {
                        offer.style.display = 'none';
                    }
                });
                
                // Mettre à jour le compteur de résultats
                document.getElementById('offersCount').textContent = visibleCount;
                
                // Afficher un message si aucun résultat
                if (visibleCount === 0) {
                    offersGrid.innerHTML = `
                        <div class="col-12">
                            <div class="no-results">
                                <div class="no-results-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h4>Aucun appel d'offres trouvé</h4>
                                <p class="text-muted">
                                    Aucun résultat ne correspond à vos critères de recherche.<br>
                                    Essayez de modifier vos filtres ou votre recherche.
                                </p>
                                <button class="btn btn-primary mt-3" onclick="resetFilters()">
                                    <i class="fas fa-refresh me-2"></i>Réinitialiser les filtres
                                </button>
                            </div>
                        </div>
                    `;
                }
            }
            
            function showOfferDetails(offerId) {
                const offer = offersData[offerId];
                if (!offer) return;
                
                currentOfferId = offerId;
                
                const categoriesHTML = offer.categories.map(cat => 
                    `<span class="badge bg-primary me-1">${cat}</span>`
                ).join('');
                
                const detailsHTML = `
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Titre</div>
                        <div class="offer-detail-value">${offer.title}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Localisation</div>
                        <div class="offer-detail-value">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>${offer.location}
                        </div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Budget estimé</div>
                        <div class="offer-detail-value">${offer.budget}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Catégories</div>
                        <div class="offer-detail-value">${categoriesHTML}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Description</div>
                        <div class="offer-detail-value">${offer.description}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Détails complets</div>
                        <div class="offer-detail-value">${offer.details}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Délai de réalisation</div>
                        <div class="offer-detail-value">${offer.deadline}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Contact</div>
                        <div class="offer-detail-value">${offer.contact}</div>
                    </div>
                    <div class="offer-detail-item">
                        <div class="offer-detail-label">Publié</div>
                        <div class="offer-detail-value">${offer.published}</div>
                    </div>
                `;
                
                document.getElementById('offerDetailsModalLabel').textContent = offer.title;
                document.getElementById('offerDetailsContent').innerHTML = detailsHTML;
                offerDetailsModal.show();
            }
            
            function showApplyForm(offerId) {
                const offer = offersData[offerId];
                if (!offer) return;
                
                currentOfferId = offerId;
                document.getElementById('applyModalLabel').textContent = `Postuler : ${offer.title}`;
                
                // Réinitialiser le formulaire
                document.getElementById('applicationForm').reset();
                
                applyModal.show();
            }
            
            function submitApplication() {
                const form = document.getElementById('applicationForm');
                const formData = new FormData(form);
                
                // Validation simple
                const name = document.getElementById('applicantName').value;
                const email = document.getElementById('applicantEmail').value;
                const phone = document.getElementById('applicantPhone').value;
                const budget = document.getElementById('proposedBudget').value;
                const details = document.getElementById('proposalDetails').value;
                
                if (!name || !email || !phone || !budget || !details) {
                    alert('Veuillez remplir tous les champs obligatoires.');
                    return;
                }
                
                // Ici, normalement, vous enverriez les données au serveur
                console.log('Candidature soumise:', {
                    offerId: currentOfferId,
                    name,
                    email,
                    phone,
                    budget,
                    details
                });
                
                // Afficher un message de succès
                alert('Votre candidature a été soumise avec succès !');
                applyModal.hide();
            }
            
            // Fonction pour réinitialiser les filtres
            window.resetFilters = function() {
                searchInput.value = '';
                professionFilter.value = 'Tous les métiers';
                locationFilter.value = 'Toutes les localités';
                // Réafficher toutes les cartes sans recharger
                const offers = offersGrid.querySelectorAll('.col-xl-6');
                offers.forEach(offer => {
                    offer.style.display = 'block';
                    offer.style.animation = '';
                });
                document.getElementById('offersCount').textContent = offers.length;
            }
            
            // Animation au chargement
            const offers = offersGrid.querySelectorAll('.col-xl-6');
            offers.forEach((offer, index) => {
                offer.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>