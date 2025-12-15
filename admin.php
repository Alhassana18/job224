<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification des droits admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php?page=login');
    exit;
}

// Traitement des actions admin
if ($_POST['action'] ?? '' == 'add_product') {
    // Ajouter un produit
    $product_data = [
        'name' => $_POST['productName'],
        'category' => $_POST['productCategory'],
        'price' => $_POST['productPrice'],
        'stock' => $_POST['productStock'],
        'description' => $_POST['productDescription']
    ];
    
    // Simulation d'ajout en base de données
    if (!isset($_SESSION['admin_products'])) {
        $_SESSION['admin_products'] = [];
    }
    
    $product_data['id'] = count($_SESSION['admin_products']) + 1;
    $product_data['created_at'] = date('Y-m-d H:i:s');
    $_SESSION['admin_products'][] = $product_data;
    
    $success_message = "Produit ajouté avec succès !";
}

if ($_POST['action'] ?? '' == 'create_offer') {
    // Créer un appel d'offre
    $offer_data = [
        'title' => $_POST['offerTitle'],
        'category' => $_POST['offerCategory'],
        'location' => $_POST['offerLocation'],
        'budget_min' => $_POST['offerBudgetMin'],
        'budget_max' => $_POST['offerBudgetMax'],
        'description' => $_POST['offerDescription'],
        'deadline' => $_POST['offerDeadline'],
        'urgency' => $_POST['offerUrgency']
    ];
    
    // Simulation d'ajout en base de données
    if (!isset($_SESSION['admin_offers'])) {
        $_SESSION['admin_offers'] = [];
    }
    
    $offer_data['id'] = count($_SESSION['admin_offers']) + 1;
    $offer_data['created_at'] = date('Y-m-d H:i:s');
    $offer_data['status'] = 'open';
    $_SESSION['admin_offers'][] = $offer_data;
    
    $success_message = "Appel d'offre créé avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }

        .admin-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border-left: 5px solid #3498db;
        }

        .admin-card.warning {
            border-left-color: #e74c3c;
        }

        .admin-card.success {
            border-left-color: #27ae60;
        }

        .stats-card {
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #6c757d;
            font-weight: 600;
        }

        .nav-tabs .nav-link {
            border: none;
            padding: 1rem 2rem;
            font-weight: 600;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border-radius: 10px 10px 0 0;
        }

        .tab-content {
            background: white;
            border-radius: 0 15px 15px 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn-admin {
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: white;
        }

        .btn-admin:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .table-admin {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .table-admin th {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            border: none;
            padding: 1rem;
        }

        .table-admin td {
            padding: 1rem;
            vertical-align: middle;
        }

        .badge-admin {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- En-tête admin -->
    <header class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-3">
                        <i class="fas fa-cogs me-2"></i>Panel d'Administration
                    </h1>
                    <p class="mb-0">Gestion complète de la plateforme Artisans-Employeurs</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <img src="<?php echo $_SESSION['user_photo']; ?>" class="rounded-circle me-3" width="50" height="50" alt="Admin">
                        <div>
                            <h6 class="mb-0"><?php echo $_SESSION['user_firstname'] . ' ' . $_SESSION['user_lastname']; ?></h6>
                            <small class="text-white-50">Administrateur</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Messages de succès -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number text-primary">156</div>
                    <div class="stats-label">Utilisateurs</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number text-success">42</div>
                    <div class="stats-label">Appels d'offres</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number text-warning">89</div>
                    <div class="stats-label">Produits</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number text-danger">23</div>
                    <div class="stats-label">Artisans actifs</div>
                </div>
            </div>
        </div>

        <!-- Navigation par onglets -->
        <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
                    <i class="fas fa-box me-2"></i>Gestion des Produits
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="offers-tab" data-bs-toggle="tab" data-bs-target="#offers" type="button" role="tab">
                    <i class="fas fa-file-contract me-2"></i>Appels d'Offres
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">
                    <i class="fas fa-users me-2"></i>Utilisateurs
                </button>
            </li>
        </ul>

        <!-- Contenu des onglets -->
        <div class="tab-content" id="adminTabsContent">
            
            <!-- Onglet Produits -->
            <div class="tab-pane fade show active" id="products" role="tabpanel">
                <div class="row">
                    <div class="col-md-4">
                        <div class="admin-card">
                            <h4 class="mb-4">
                                <i class="fas fa-plus-circle me-2"></i>Ajouter un Produit
                            </h4>
                            <form method="POST">
                                <input type="hidden" name="action" value="add_product">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nom du produit</label>
                                    <input type="text" class="form-control" name="productName" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Catégorie</label>
                                    <select class="form-select" name="productCategory" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Matériaux">Matériaux</option>
                                        <option value="Outillage">Outillage</option>
                                        <option value="Peinture">Peinture</option>
                                        <option value="Électricité">Électricité</option>
                                        <option value="Plomberie">Plomberie</option>
                                    </select>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Prix (FCFA)</label>
                                        <input type="number" class="form-control" name="productPrice" step="0.01" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Stock</label>
                                        <input type="number" class="form-control" name="productStock" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea class="form-control" name="productDescription" rows="3" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-admin w-100">
                                    <i class="fas fa-save me-2"></i>Ajouter le Produit
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="admin-card">
                            <h4 class="mb-4">
                                <i class="fas fa-list me-2"></i>Liste des Produits
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-admin">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom</th>
                                            <th>Catégorie</th>
                                            <th>Prix</th>
                                            <th>Stock</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $products = $_SESSION['admin_products'] ?? [];
                                        foreach ($products as $product): 
                                        ?>
                                        <tr>
                                            <td><?php echo $product['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                <br><small class="text-muted"><?php echo substr($product['description'], 0, 50); ?>...</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary badge-admin"><?php echo $product['category']; ?></span>
                                            </td>
                                            <td>
                                                <strong class="text-success"><?php echo number_format($product['price'], 0, ',', ' '); ?> gnf</strong>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $product['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?> badge-admin">
                                                    <?php echo $product['stock']; ?> unités
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        
                                        <?php if (empty($products)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-box fa-2x mb-3"></i>
                                                <p>Aucun produit ajouté</p>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Onglet Appels d'Offres -->
            <div class="tab-pane fade" id="offers" role="tabpanel">
                <div class="row">
                    <div class="col-md-4">
                        <div class="admin-card success">
                            <h4 class="mb-4">
                                <i class="fas fa-plus-circle me-2"></i>Créer un Appel d'Offre
                            </h4>
                            <form method="POST">
                                <input type="hidden" name="action" value="create_offer">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Titre de l'offre</label>
                                    <input type="text" class="form-control" name="offerTitle" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Catégorie</label>
                                    <select class="form-select" name="offerCategory" required>
                                        <option value="">Sélectionner</option>
                                        <option value="Plomberie">Plomberie</option>
                                        <option value="Électricité">Électricité</option>
                                        <option value="Peinture">Peinture</option>
                                        <option value="Maçonnerie">Maçonnerie</option>
                                        <option value="Menuiserie">Menuiserie</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Localisation</label>
                                    <input type="text" class="form-control" name="offerLocation" required>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Budget min (gnf)</label>
                                        <input type="number" class="form-control" name="offerBudgetMin" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Budget max (gnf)</label>
                                        <input type="number" class="form-control" name="offerBudgetMax" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea class="form-control" name="offerDescription" rows="3" required></textarea>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Date limite</label>
                                        <input type="date" class="form-control" name="offerDeadline" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Urgence</label>
                                        <select class="form-select" name="offerUrgency" required>
                                            <option value="low">Faible</option>
                                            <option value="medium" selected>Moyenne</option>
                                            <option value="high">Élevée</option>
                                            <option value="urgent">Urgent</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-admin w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Publier l'Offre
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="admin-card success">
                            <h4 class="mb-4">
                                <i class="fas fa-list me-2"></i>Appels d'Offres Actifs
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-admin">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Titre</th>
                                            <th>Catégorie</th>
                                            <th>Budget</th>
                                            <th>Date limite</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $offers = $_SESSION['admin_offers'] ?? [];
                                        foreach ($offers as $offer): 
                                        ?>
                                        <tr>
                                            <td><?php echo $offer['id']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($offer['title']); ?></strong>
                                                <br><small class="text-muted"><?php echo $offer['location']; ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-success badge-admin"><?php echo $offer['category']; ?></span>
                                            </td>
                                            <td>
                                                <strong class="text-primary">
                                                    <?php echo number_format($offer['budget_min'], 0, ',', ' '); ?> - 
                                                    <?php echo number_format($offer['budget_max'], 0, ',', ' '); ?> gnf
                                                </strong>
                                            </td>
                                            <td>
                                                <?php echo date('d/m/Y', strtotime($offer['deadline'])); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning badge-admin"><?php echo $offer['status']; ?></span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-success">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                        
                                        <?php if (empty($offers)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="fas fa-file-contract fa-2x mb-3"></i>
                                                <p>Aucun appel d'offre créé</p>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Onglet Utilisateurs -->
            <div class="tab-pane fade" id="users" role="tabpanel">
                <div class="admin-card warning">
                    <h4 class="mb-4">
                        <i class="fas fa-users me-2"></i>Gestion des Utilisateurs
                    </h4>
                    <div class="table-responsive">
                        <table class="table table-admin">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Utilisateur</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Inscription</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="User">
                                            <div>
                                                <strong>Jean Dupont</strong><br>
                                                <small class="text-muted">Plombier</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>jean.dupont@example.com</td>
                                    <td><span class="badge bg-primary badge-admin">Artisan</span></td>
                                    <td>15/01/2024</td>
                                    <td><span class="badge bg-success badge-admin">Actif</span></td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="User">
                                            <div>
                                                <strong>Sophie Martin</strong><br>
                                                <small class="text-muted">Employeur</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>sophie.martin@example.com</td>
                                    <td><span class="badge bg-success badge-admin">Employeur</span></td>
                                    <td>20/01/2024</td>
                                    <td><span class="badge bg-success badge-admin">Actif</span></td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Script pour gérer les dates limites
        document.addEventListener('DOMContentLoaded', function() {
            // Définir la date minimale pour les deadlines (aujourd'hui)
            const today = new Date().toISOString().split('T')[0];
            const deadlineInput = document.querySelector('input[name="offerDeadline"]');
            if (deadlineInput) {
                deadlineInput.min = today;
            }
            
            // Animation des onglets
            const triggerTabList = [].slice.call(document.querySelectorAll('#adminTabs button'));
            triggerTabList.forEach(function (triggerEl) {
                var tabTrigger = new bootstrap.Tab(triggerEl);
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });
        });
    </script>
</body>
</html>