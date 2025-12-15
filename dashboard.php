<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Vérification de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
?>

<h2 class="mb-4">Tableau de bord</h2>

<div class="row">
    <div class="col-md-8">
        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <h3>5</h3>
                    <p>Appels d'offres publiés</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <h3>12</h3>
                    <p>Devis reçus</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <h3>3</h3>
                    <p>Projets en cours</p>
                </div>
            </div>
        </div>
        
        <!-- Actions rapides -->
        <div class="dashboard-card mb-4">
            <h4 class="mb-3">Actions rapides</h4>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-3">
                    <a href="?page=offres" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>Trouver un appel d'offres
                    </a>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <a href="?page=artisans" class="btn btn-success w-100">
                        <i class="fas fa-search me-2"></i>Trouver un artisan
                    </a>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <button type="button" class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#createOfferModal">
                        <i class="fas fa-file-plus me-2"></i>Créer un appel d'offre
                    </button>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <button type="button" class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-box me-2"></i>Ajouter un produit
                    </button>
                </div>
                <div class="col-md-6 col-lg-4 mb-3">
                    <a href="?page=products" class="btn btn-danger w-100">
                        <i class="fas fa-shopping-cart me-2"></i>Acheter un produit
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Appels d'offres récents -->
        <div class="dashboard-card">
            <h4 class="mb-3">Mes appels d'offres récents</h4>
            <div class="list-group">
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Rénovation salle de bain</h5>
                        <small>Il y a 3 jours</small>
                    </div>
                    <p class="mb-1">Saala ndouyebhe - Plomberie, Carrelage</p>
                    <small><span class="badge bg-warning">En attente de devis</span></small>
                </div>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Installation électrique cuisine</h5>
                        <small>Il y a 1 semaine</small>
                    </div>
                    <p class="mb-1">Ndjoulo Kounabhe - Électricité</p>
                    <small><span class="badge bg-success">Devis reçus</span></small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Profil utilisateur -->
        <div class="dashboard-card text-center">
            <img src="<?php echo $_SESSION['user_photo']; ?>" class="profile-img mb-3" alt="Photo de profil">
            <h4><?php echo $_SESSION['user_firstname'] . ' ' . $_SESSION['user_lastname']; ?></h4>
            <p class="text-muted"><?php echo $_SESSION['user_profession']; ?></p>
            <p><i class="fas fa-map-marker-alt me-2"></i><?php echo $_SESSION['user_location']; ?></p>
            <a href="?page=profile" class="btn btn-outline-primary w-100">Modifier mon profil</a>
        </div>
        
        <!-- Artisans récemment consultés -->
        <div class="dashboard-card">
            <h5 class="mb-3">Artisans récemment consultés</h5>
            <div class="d-flex align-items-center mb-3">
                <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="Artisan">
                <div>
                    <h6 class="mb-0">Abdoulaye</h6>
                    <small class="text-muted">Plombier - Tata</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <img src="https://via.placeholder.com/40" class="rounded-circle me-3" alt="Artisan">
                <div>
                    <h6 class="mb-0">Amadou</h6>
                    <small class="text-muted">Électricienne - Tata 2</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de création d'appel d'offres -->
<div class="modal fade" id="createOfferModal" tabindex="-1" aria-labelledby="createOfferModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createOfferModalLabel">
                    <i class="fas fa-file-plus me-2"></i>Créer un nouvel appel d'offres
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createOfferForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="offerTitle" class="form-label fw-bold">Titre de l'offre</label>
                            <input type="text" class="form-control" id="offerTitle" name="offerTitle" placeholder="Ex: Rénovation salle de bain" required>
                        </div>
                        <div class="col-md-6">
                            <label for="offerCategory" class="form-label fw-bold">Catégorie</label>
                            <select class="form-select" id="offerCategory" name="offerCategory" required>
                                <option value="">Sélectionner une catégorie</option>
                                <option value="Plomberie">Plomberie</option>
                                <option value="Électricité">Électricité</option>
                                <option value="Peinture">Peinture</option>
                                <option value="Maçonnerie">Maçonnerie</option>
                                <option value="Menuiserie">Menuiserie</option>
                                <option value="Carrelage">Carrelage</option>
                                <option value="Couverture">Couverture</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="offerLocation" class="form-label fw-bold">Localisation</label>
                            <input type="text" class="form-control" id="offerLocation" name="offerLocation" placeholder="Ex: Paris" required>
                        </div>
                        <div class="col-md-6">
                            <label for="offerBudget" class="form-label fw-bold">Budget estimé (€)</label>
                            <input type="number" class="form-control" id="offerBudget" name="offerBudget" placeholder="Ex: 1500" min="0" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="offerDescription" class="form-label fw-bold">Description détaillée</label>
                        <textarea class="form-control" id="offerDescription" name="offerDescription" rows="5" placeholder="Décrivez en détail votre projet, les travaux à réaliser, les contraintes, les délais souhaités..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="offerDeadline" class="form-label fw-bold">Date limite de réponse</label>
                        <input type="date" class="form-control" id="offerDeadline" name="offerDeadline" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Type de projet</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="projectType" id="projectType1" value="urgent" checked>
                            <label class="form-check-label" for="projectType1">
                                Projet urgent (à réaliser rapidement)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="projectType" id="projectType2" value="planned">
                            <label class="form-check-label" for="projectType2">
                                Projet planifié (délai flexible)
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Annuler
                </button>
                <a href="?page=offres" class="btn btn-outline-primary">
                    <i class="fas fa-search me-2"></i>Trouver un appel d'offre
                </a>
                <button type="button" class="btn btn-primary" id="submitOfferBtn">
                    <i class="fas fa-paper-plane me-2"></i>Publier l'offre
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'ajout de produit -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="addProductModalLabel">
                    <i class="fas fa-box me-2"></i>Ajouter un nouveau produit
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addProductForm" method="POST" action="add_product.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_product">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="productName" class="form-label fw-bold">Nom du produit</label>
                            <input type="text" class="form-control" id="productName" name="productName" 
                                   placeholder="Ex: Ciment 32.5R" required>
                        </div>
                        <div class="col-md-6">
                            <label for="productCategory" class="form-label fw-bold">Catégorie</label>
                            <select class="form-select" id="productCategory" name="productCategory" required>
                                <option value="">Sélectionner une catégorie</option>
                                <option value="Matériaux">Matériaux</option>
                                <option value="Outillage">Outillage</option>
                                <option value="Quincaillerie">Quincaillerie</option>
                                <option value="Peinture">Peinture</option>
                                <option value="Électricité">Électricité</option>
                                <option value="Plomberie">Plomberie</option>
                                <option value="Carrelage">Carrelage</option>
                                <option value="Menuiserie">Menuiserie</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="productPrice" class="form-label fw-bold">Prix (FCFA)</label>
                            <input type="number" class="form-control" id="productPrice" name="productPrice" 
                                   placeholder="Ex: 25000" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label for="productStock" class="form-label fw-bold">Quantité en stock</label>
                            <input type="number" class="form-control" id="productStock" name="productStock" 
                                   placeholder="Ex: 100" min="0" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="productDescription" class="form-label fw-bold">Description du produit</label>
                        <textarea class="form-control" id="productDescription" name="productDescription" 
                                  rows="4" placeholder="Décrivez votre produit en détail..." required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="productImage" class="form-label fw-bold">Image du produit</label>
                        <div class="file-upload-container">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-text">
                                Cliquez pour télécharger ou glissez-déposez une image
                            </div>
                            <div class="file-upload-hint">
                                PNG, JPG, JPEG - Max 5MB
                            </div>
                            <input type="file" class="form-control" id="productImage" name="productImage" 
                                   accept="image/*" required>
                        </div>
                        <div class="preview-container mt-3" id="imagePreviewContainer" style="display: none;">
                            <img src="" class="preview-image" id="imagePreview" alt="Aperçu de l'image" style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Annuler
                </button>
                <button type="button" class="btn btn-warning" id="submitProductBtn">
                    <i class="fas fa-plus me-2"></i>Ajouter le produit
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de l'offre
    const submitOfferBtn = document.getElementById('submitOfferBtn');
    const createOfferForm = document.getElementById('createOfferForm');
    
    if (submitOfferBtn) {
        submitOfferBtn.addEventListener('click', function() {
            // Validation simple du formulaire
            const title = document.getElementById('offerTitle').value;
            const category = document.getElementById('offerCategory').value;
            const description = document.getElementById('offerDescription').value;
            
            if (!title || !category || !description) {
                alert('Veuillez remplir tous les champs obligatoires.');
                return;
            }
            
            // Simulation d'envoi du formulaire
            submitOfferBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Publication...';
            submitOfferBtn.disabled = true;
            
            // Simulation d'un délai d'envoi
            setTimeout(function() {
                alert('Votre appel d\'offres a été publié avec succès !');
                const modal = bootstrap.Modal.getInstance(document.getElementById('createOfferModal'));
                modal.hide();
                
                // Réinitialiser le formulaire
                createOfferForm.reset();
                submitOfferBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Publier l\'offre';
                submitOfferBtn.disabled = false;
            }, 2000);
        });
    }
    
    // Définir la date minimale pour la date limite (aujourd'hui)
    const today = new Date().toISOString().split('T')[0];
    if (document.getElementById('offerDeadline')) {
        document.getElementById('offerDeadline').min = today;
    }

    // Gestion du produit
    const submitProductBtn = document.getElementById('submitProductBtn');
    const addProductForm = document.getElementById('addProductForm');
    const productImage = document.getElementById('productImage');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    
    // Gestion de l'aperçu de l'image
    if (productImage) {
        productImage.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Soumission du formulaire produit
    if (submitProductBtn) {
        submitProductBtn.addEventListener('click', function() {
            // Validation du formulaire
            const name = document.getElementById('productName').value;
            const category = document.getElementById('productCategory').value;
            const price = document.getElementById('productPrice').value;
            const stock = document.getElementById('productStock').value;
            const description = document.getElementById('productDescription').value;
            const image = document.getElementById('productImage').files[0];
            
            if (!name || !category || !price || !stock || !description || !image) {
                alert('Veuillez remplir tous les champs obligatoires.');
                return;
            }
            
            // Simulation d'envoi du formulaire
            submitProductBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Ajout en cours...';
            submitProductBtn.disabled = true;
            
            // Simulation d'un délai d'envoi
            setTimeout(function() {
                alert('Produit ajouté avec succès !');
                const modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
                modal.hide();
                
                // Réinitialiser le formulaire
                addProductForm.reset();
                imagePreviewContainer.style.display = 'none';
                submitProductBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Ajouter le produit';
                submitProductBtn.disabled = false;
            }, 2000);
        });
    }
});
</script>

<style>
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-radius: 15px 15px 0 0;
}

.form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 0.75rem 1rem;
}

.form-control:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
}

.btn {
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
}

.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2980b9, #3498db);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

.btn-outline-primary {
    border: 2px solid #3498db;
    color: #3498db;
}

.btn-outline-primary:hover {
    background: #3498db;
    color: white;
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    border: none;
    color: #212529;
    font-weight: 600;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800, #ffc107);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
}

.file-upload-container {
    border: 2px dashed #dee2e6;
    border-radius: 10px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
    background: #f8f9fa;
    cursor: pointer;
    position: relative;
}

.file-upload-container:hover {
    border-color: #ffc107;
    background: #fffbf0;
}

.file-upload-container.dragover {
    border-color: #ffc107;
    background: #ffeaa7;
    transform: scale(1.02);
}

.file-upload-icon {
    font-size: 2.5rem;
    color: #ffc107;
    margin-bottom: 1rem;
}

.file-upload-text {
    color: #495057;
    font-weight: 600;
}

.file-upload-hint {
    color: #6c757d;
    font-size: 0.85rem;
    margin-top: 0.5rem;
}

#productImage {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.preview-image {
    border-radius: 10px;
    border: 2px solid #ffc107;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}
</style>