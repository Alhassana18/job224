<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisans - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Le CSS complet fourni ci-dessus */
        /* Styles pour la page des artisans */
.page-header {
    background: linear-gradient(135deg, #27ae60, #229954);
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
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23ffffff" opacity="0.1"><polygon points="0,0 1000,100 1000,0"/></svg>');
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
    border-color: #27ae60;
    background: white;
    box-shadow: 0 0 0 0.2rem rgba(39, 174, 96, 0.15);
    z-index: 3;
}

.btn-search {
    background: linear-gradient(135deg, #27ae60, #229954);
    border: 2px solid #27ae60;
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
    background: linear-gradient(135deg, #229954, #27ae60);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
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
    border-color: #27ae60;
    box-shadow: 0 0 0 0.2rem rgba(39, 174, 96, 0.15);
    background: white;
}

/* Cartes d'artisans */
.artisan-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
    background: white;
    position: relative;
    overflow: hidden;
    border-top: 5px solid #27ae60;
}

.artisan-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(39, 174, 96, 0.05), transparent);
    transition: left 0.6s ease;
}

.artisan-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
}

.artisan-card:hover::before {
    left: 100%;
}

.artisan-card .card-body {
    padding: 2.5rem 2rem;
    position: relative;
    z-index: 2;
}

/* Avatar des artisans */
.artisan-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #27ae60;
    box-shadow: 0 8px 25px rgba(39, 174, 96, 0.3);
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
}

.artisan-card:hover .artisan-avatar {
    transform: scale(1.1);
    box-shadow: 0 12px 35px rgba(39, 174, 96, 0.4);
}

.card-title {
    color: #2c3e50;
    font-weight: 700;
    font-size: 1.4rem;
    margin-bottom: 0.5rem;
}

.card-text.text-muted {
    color: #27ae60 !important;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card-text:not(.text-muted) {
    color: #6c757d;
    margin-bottom: 1.5rem;
}

.card-text i {
    color: #27ae60;
    width: 16px;
}

/* Système de notation */
.rating-stars {
    margin-bottom: 1.5rem;
}

.star {
    color: #f39c12;
    font-size: 1.2rem;
    margin: 0 1px;
}

.rating-value {
    font-weight: 700;
    color: #2c3e50;
    font-size: 1.1rem;
}

.rating-count {
    color: #6c757d;
    font-size: 0.9rem;
    margin-left: 0.5rem;
}

/* Bouton de profil */
.btn-profile {
    background: linear-gradient(135deg, #27ae60, #229954);
    border: 2px solid #27ae60;
    border-radius: 50px;
    color: white;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
}

.btn-profile::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-profile:hover {
    background: linear-gradient(135deg, #229954, #27ae60);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
    color: white;
}

.btn-profile:hover::before {
    left: 100%;
}

.btn-profile:active {
    transform: translateY(-1px);
}

/* Badges de spécialités */
.specialties {
    margin: 1.5rem 0;
}

.specialty-badge {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin: 0.2rem;
    display: inline-block;
}

/* Statistiques artisan */
.artisan-stats {
    display: flex;
    justify-content: space-around;
    margin: 1.5rem 0;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 15px;
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-weight: 800;
    font-size: 1.5rem;
    color: #27ae60;
    display: block;
}

.stat-label {
    font-size: 0.8rem;
    color: #6c757d;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Indicateur de disponibilité */
.availability-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #27ae60;
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.availability-badge.available {
    background: #27ae60;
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
    border-color: #27ae60;
    color: #27ae60;
    background: #f8f9fa;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #27ae60, #229954);
    border-color: #27ae60;
    color: white;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    color: #6c757d;
    border-color: #e9ecef;
    opacity: 0.6;
}

/* Informations sur les résultats */
.results-info {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    border-left: 4px solid #27ae60;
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

.artisan-card {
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
    
    .artisan-card .card-body {
        padding: 2rem 1.5rem;
    }
    
    .artisan-avatar {
        width: 100px;
        height: 100px;
    }
    
    .btn-back {
        padding: 0.5rem 1.2rem;
        font-size: 0.9rem;
    }
    
    .artisan-stats {
        flex-direction: column;
        gap: 1rem;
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
    
    .artisan-card .card-body {
        padding: 1.5rem 1.2rem;
    }
    
    .artisan-avatar {
        width: 80px;
        height: 80px;
    }
}

/* Loading state */
.loading-artisans {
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
    color: #27ae60;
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
    border-color: #27ae60;
    color: #27ae60;
}

.filter-tag.active {
    background: linear-gradient(135deg, #27ae60, #229954);
    border-color: #27ae60;
    color: white;
}

/* Indicateur de statut en ligne */
.online-indicator {
    position: absolute;
    top: 1rem;
    left: 1rem;
    width: 12px;
    height: 12px;
    background: #27ae60;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.online-indicator.offline {
    background: #95a5a6;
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
                        <h1 class="page-title mb-0">Nos Artisans Qualifiés</h1>
                    </div>
                    <p class="page-subtitle mb-0">
                        Découvrez nos artisans certifiés près de chez vous
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-inline-block bg-white bg-opacity-20 rounded-pill px-3 py-1">
                        <small class="text-white">
                            <i class="fas fa-users me-1"></i>
                            <span id="artisansCountHeader">12</span> artisans disponibles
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
                        <i class="fas fa-search me-2 text-success"></i>Rechercher un artisan
                    </label>
                    <div class="input-group">
                        <input type="text" class="form-control search-input" 
                               placeholder="Ex: Plombier, Paris, Jean...">
                        <button class="btn btn-search" type="button" id="searchButton">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <label class="form-label fw-bold">
                        <i class="fas fa-briefcase me-2 text-success"></i>Métier
                    </label>
                     <select class="form-select filter-select" id="professionFilter">
                        <option selected>Tous les métiers</option>
                        <option>Plombier</option>
                        <option>Électricien</option>
                        <option>Peintre</option>
                        <option>Maçon</option>
                        <option>Menuisier</option>
                        <option>Carreleur</option>
                        <option>Couvreur</option>
                    </select> 
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-map-marker-alt me-2 text-success"></i>Localisation
                    </label>
                    <select class="form-select filter-select" id="locationFilter">
                        <option selected>Toutes les localités</option>
                        <option>Safatou 1</option>
                        <option>Fafabhe</option>
                        <option>Daka</option>
                        <option>Bambaya</option>
                        <option>Konkola</option>
                        <option>Fady</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Informations sur les résultats -->
        <div class="results-info">
            <p class="results-count mb-0">
                <i class="fas fa-user-tie me-2 text-success"></i>
                <span id="artisansCountResults">6</span> artisans correspondent à vos critères
            </p>
        </div>

        <!-- Grille des artisans -->
        <div class="row" id="artisansGrid">
            <!-- Artisan 1 -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card artisan-card h-100">
                    <div class="online-indicator"></div>
                    <span class="availability-badge available">Disponible</span>
                    <div class="card-body text-center">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" 
                             class="artisan-avatar mb-3" alt="Boubacar">
                        <h5 class="card-title">Boubacar</h5>
                        <p class="card-text text-muted">Plombier Certifié</p>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Daka</strong>
                        </p>
                        
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star-half-alt star"></i>
                            <span class="rating-value ms-1">4.5</span>
                            <span class="rating-count">(24 avis)</span>
                        </div>

                        <div class="specialties mb-3">
                            <span class="specialty-badge">Chauffage</span>
                            <span class="specialty-badge">Sanitaire</span>
                            <span class="specialty-badge">Dépannage</span>
                        </div>

                        <div class="artisan-stats">
                            <div class="stat-item">
                                <span class="stat-value">156</span>
                                <span class="stat-label">Projets</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">5</span>
                                <span class="stat-label">Ans</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">98%</span>
                                <span class="stat-label">Satisfaction</span>
                            </div>
                        </div>

                        <!-- Dans chaque carte d'artisan, modifiez le bouton "Voir le profil" -->
                         <a href="index.php?page=artisan_profile&id=1" class="btn btn-profile mt-3">
                        <i class="fas fa-user me-2"></i>Voir le profil
                       </a>
                    </div>
                </div>
            </div>
            
            <!-- Artisan 2 -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card artisan-card h-100">
                    <div class="online-indicator"></div>
                    <span class="availability-badge available">Disponible</span>
                    <div class="card-body text-center">
                        <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" 
                             class="artisan-avatar mb-3" alt="Ousmane">
                        <h5 class="card-title">Ousmane</h5>
                        <p class="card-text text-muted">Électricienne Experte</p>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Bambaya</strong>
                        </p>
                        
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <span class="rating-value ms-1">5.0</span>
                            <span class="rating-count">(18 avis)</span>
                        </div>

                        <div class="specialties mb-3">
                            <span class="specialty-badge">Tableau électrique</span>
                            <span class="specialty-badge">Éclairage</span>
                            <span class="specialty-badge">Domotique</span>
                        </div>

                        <div class="artisan-stats">
                            <div class="stat-item">
                                <span class="stat-value">89</span>
                                <span class="stat-label">Projets</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">3</span>
                                <span class="stat-label">Ans</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">100%</span>
                                <span class="stat-label">Satisfaction</span>
                            </div>
                        </div>

                        <!-- Dans chaque carte d'artisan, modifiez le bouton "Voir le profil" -->
                   <a href="index.php?page=artisan_profile&id=1" class="btn btn-profile mt-3">
                    <i class="fas fa-user me-2"></i>Voir le profil
                </a>
                    </div>
                </div>
            </div>
            
            <!-- Artisan 3 -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card artisan-card h-100">
                    <div class="online-indicator offline"></div>
                    <span class="availability-badge">Disponoble</span>
                    <div class="card-body text-center">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&q=80" 
                             class="artisan-avatar mb-3" alt="Aliou">
                        <h5 class="card-title">Aliou</h5>
                        <p class="card-text text-muted">Peintre Décorateur</p>
                        <p class="card-text">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Safatou</strong>
                        </p>
                        
                        <div class="rating-stars mb-3">
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="fas fa-star star"></i>
                            <i class="far fa-star star"></i>
                            <span class="rating-value ms-1">4.0</span>
                            <span class="rating-count">(32 avis)</span>
                        </div>

                        <div class="specialties mb-3">
                            <span class="specialty-badge">Intérieur</span>
                            <span class="specialty-badge">Extérieur</span>
                            <span class="specialty-badge">Décoration</span>
                        </div>

                        <div class="artisan-stats">
                            <div class="stat-item">
                                <span class="stat-value">214</span>
                                <span class="stat-label">Projets</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">8</span>
                                <span class="stat-label">Ans</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value">96%</span>
                                <span class="stat-label">Satisfaction</span>
                            </div>
                        </div>

                       <!-- Dans chaque carte d'artisan, modifiez le bouton "Voir le profil" -->
              <!-- Dans chaque carte d'artisan, modifiez le bouton "Voir le profil" -->
               <a href="index.php?page=artisan_profile&id=1" class="btn btn-profile mt-3">
            <i class="fas fa-user me-2"></i>Voir le profil
              </a>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // JavaScript pour les fonctionnalités interactives
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const searchButton = document.getElementById('searchButton');
            const professionFilter = document.getElementById('professionFilter');
            const locationFilter = document.getElementById('locationFilter');
            const artisansGrid = document.getElementById('artisansGrid');
            
            // Recherche en temps réel
            searchInput.addEventListener('input', performSearch);
            searchButton.addEventListener('click', performSearch);
            professionFilter.addEventListener('change', performSearch);
            locationFilter.addEventListener('change', performSearch);
            
            function performSearch() {
                const searchTerm = searchInput.value.toLowerCase();
                const profession = professionFilter.value;
                const location = locationFilter.value;
                
                const artisans = artisansGrid.querySelectorAll('.col-xl-4');
                let visibleCount = 0;
                
                artisans.forEach(artisan => {
                    const name = artisan.querySelector('.card-title').textContent.toLowerCase();
                    const metier = artisan.querySelector('.card-text.text-muted').textContent.toLowerCase();
                    const locationText = artisan.querySelector('.card-text strong').textContent.toLowerCase();
                    
                    const matchesSearch = !searchTerm || 
                        name.includes(searchTerm) || 
                        metier.includes(searchTerm);
                    
                    const matchesProfession = profession === 'Tous les métiers' || 
                        metier.includes(profession.toLowerCase());
                    
                    const matchesLocation = location === 'Toutes les localités' || 
                        locationText.includes(location.toLowerCase());
                    
                    if (matchesSearch && matchesProfession && matchesLocation) {
                        artisan.style.display = 'block';
                        visibleCount++;
                        // Animation d'apparition
                        artisan.style.animation = 'fadeInUp 0.5s ease-out';
                    } else {
                        artisan.style.display = 'none';
                    }
                });
                
                // Mettre à jour le compteur de résultats
                const headerCount = document.getElementById('artisansCountHeader');
                const resultsCount = document.getElementById('artisansCountResults');
                if (headerCount) headerCount.textContent = visibleCount;
                if (resultsCount) resultsCount.textContent = visibleCount;
                
                // Afficher un message si aucun résultat
                if (visibleCount === 0) {
                    artisansGrid.innerHTML = `
                        <div class="col-12">
                            <div class="no-results">
                                <div class="no-results-icon">
                                    <i class="fas fa-user-slash"></i>
                                </div>
                                <h4>Aucun artisan trouvé</h4>
                                <p class="text-muted">
                                    Aucun artisan ne correspond à vos critères de recherche.<br>
                                    Essayez de modifier vos filtres ou votre recherche.
                                </p>
                                <button class="btn btn-success mt-3" onclick="resetFilters()">
                                    <i class="fas fa-refresh me-2"></i>Réinitialiser les filtres
                                </button>
                            </div>
                        </div>
                    `;
                }
            }
            
            // Fonction pour réinitialiser les filtres
            window.resetFilters = function() {
                searchInput.value = '';
                professionFilter.value = 'Tous les métiers';
                locationFilter.value = 'Toutes les localités';
                // Réafficher toutes les cartes sans recharger
                const artisans = artisansGrid.querySelectorAll('.col-xl-4');
                artisans.forEach(artisan => {
                    artisan.style.display = 'block';
                    artisan.style.animation = '';
                });
                const headerCount = document.getElementById('artisansCountHeader');
                const resultsCount = document.getElementById('artisansCountResults');
                const total = artisans.length;
                if (headerCount) headerCount.textContent = total;
                if (resultsCount) resultsCount.textContent = total;
            }
            
            // Animation au chargement
            const artisans = artisansGrid.querySelectorAll('.col-xl-4');
            artisans.forEach((artisan, index) => {
                artisan.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>