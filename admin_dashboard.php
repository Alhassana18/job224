<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php?page=login');
    exit;
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <h2 class="mb-4">
                    <i class="fas fa-cogs me-2"></i>Tableau de Bord Administrateur
                </h2>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center text-white bg-primary">
                            <div class="card-body">
                                <h3>156</h3>
                                <p>Utilisateurs total</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center text-white bg-success">
                            <div class="card-body">
                                <h3>42</h3>
                                <p>Appels d'offres</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center text-white bg-warning">
                            <div class="card-body">
                                <h3>89</h3>
                                <p>Produits</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center text-white bg-danger">
                            <div class="card-body">
                                <h3>23</h3>
                                <p>Artisans actifs</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4>Actions Rapides</h4>
                            <div class="d-grid gap-2">
                                <a href="index.php?page=admin" class="btn btn-primary">
                                    <i class="fas fa-cogs me-2"></i>Panel d'Administration Complet
                                </a>
                                <a href="index.php?page=products" class="btn btn-success">
                                    <i class="fas fa-box me-2"></i>Gérer les Produits
                                </a>
                                <a href="index.php?page=offres" class="btn btn-info">
                                    <i class="fas fa-file-contract me-2"></i>Voir les Appels d'Offres
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="dashboard-card">
                            <h4>Dernières Activités</h4>
                            <div class="list-group">
                                <div class="list-group-item">
                                    <small class="text-muted">Il y a 2 heures</small>
                                    <p class="mb-1">Nouvel utilisateur inscrit: Pierre Martin</p>
                                </div>
                                <div class="list-group-item">
                                    <small class="text-muted">Il y a 4 heures</small>
                                    <p class="mb-1">Nouvel appel d'offre créé: Rénovation cuisine</p>
                                </div>
                                <div class="list-group-item">
                                    <small class="text-muted">Il y a 1 jour</small>
                                    <p class="mb-1">Nouveau produit ajouté: Peinture blanche</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>