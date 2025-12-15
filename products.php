
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Récupérer les produits (en simulation depuis la session)
$products = [];
if (isset($_SESSION['user_products'])) {
    $products = $_SESSION['user_products'];
}

// Produits par défaut (à remplacer par ceux de la base de données)
$default_products = [
    [
        'id' => 1,
        'name' => 'Ciment 32.5R',
        'description' => 'Ciment haute résistance pour tous types de travaux de maçonnerie.',
        'price' => 25000,
        'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80',
        'category' => 'Matériaux'
    ],
    // ... autres produits par défaut
];

// Fusionner les produits ajoutés avec les produits par défaut
$all_products = array_merge($products, $default_products);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique Produits - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Styles pour la page des produits */
        .page-header {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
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

        /* Cartes de produits */
        .product-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            background: white;
            position: relative;
            overflow: hidden;
            border-top: 5px solid #e74c3c;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(231, 76, 60, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .product-card:hover::before {
            left: 100%;
        }

        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .product-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #e74c3c;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-badge.new {
            background: #27ae60;
        }

        .product-badge.sale {
            background: #f39c12;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 800;
            color: #e74c3c;
        }

        .product-old-price {
            font-size: 1rem;
            text-decoration: line-through;
            color: #6c757d;
        }

        .btn-buy {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border: none;
            border-radius: 10px;
            color: white;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-buy:hover {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
            color: white;
        }

        /* Filtres */
        .search-filter-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 1px solid #f0f0f0;
        }

        /* Panier */
        .cart-sidebar {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 2rem;
        }

        .cart-item {
            border-bottom: 1px solid #f0f0f0;
            padding: 1rem 0;
        }

        .cart-total {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c3e50;
        }

        /* Animation */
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

        .product-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header {
                padding: 2rem 0;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .cart-sidebar {
                position: relative;
                top: 0;
                margin-top: 2rem;
            }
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
                        <a href="index.php?page=dashboard" class="btn btn-back me-3">
                            <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                        </a>
                        <h1 class="page-title mb-0">Boutique en ligne</h1>
                    </div>
                    <p class="page-subtitle mb-0">
                        Découvrez nos produits de qualité pour vos projets
                    </p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-inline-block bg-white bg-opacity-20 rounded-pill px-3 py-1">
                        <small class="text-white">
                            <i class="fas fa-tags me-1"></i>
                            <span id="productsCount">12</span> produits disponibles
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- Colonne des produits -->
            <div class="col-lg-9">
                <!-- Barre de recherche et filtres -->
                <div class="search-filter-container">
                    <div class="row align-items-end">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-bold">
                                <i class="fas fa-search me-2 text-danger"></i>Rechercher un produit
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control search-input" 
                                       placeholder="Ex: Ciment, Peinture, Outillage...">
                                <button class="btn btn-search" type="button" id="searchButton">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <label class="form-label fw-bold">
                                <i class="fas fa-filter me-2 text-danger"></i>Catégorie
                            </label>
                            <select class="form-select filter-select" id="categoryFilter">
                                <option selected>Toutes les catégories</option>
                                <option>Matériaux</option>
                                <option>Outillage</option>
                                <option>Quincaillerie</option>
                                <option>Peinture</option>
                                <option>Électricité</option>
                                <option>Plomberie</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-sort me-2 text-danger"></i>Trier par
                            </label>
                            <select class="form-select filter-select" id="sortFilter">
                                <option selected>Pertinence</option>
                                <option>Prix croissant</option>
                                <option>Prix décroissant</option>
                                <option>Nouveautés</option>
                                <option>Populaires</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Grille des produits -->
                <div class="row" id="productsGrid">
                    <!-- Produit 1 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <span class="product-badge new">Nouveau</span>
                            <img src="https://images.unsplash.com/photo-1563453392212-326f5e854473?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Ciment haute résistance">
                            <div class="card-body">
                                <h5 class="card-title">Ciment 32.5R</h5>
                                <p class="card-text">Ciment haute résistance pour tous types de travaux de maçonnerie.</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">25.000 gnf</span>
                                        <small class="product-old-price d-block">28.000 gnf</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(1, 'Ciment 32.5R', 25000, 'https://images.unsplash.com/photo-1563453392212-326f5e854473?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Produit 2 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <span class="product-badge sale">Promo</span>
                            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Peinture murale">
                            <div class="card-body">
                                <h5 class="card-title">Peinture Blanche Mate</h5>
                                <p class="card-text">Peinture acrylique de haute qualité, couvrance exceptionnelle.</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">18.500 gnf</span>
                                        <small class="product-old-price d-block">22.000 gnf</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(2, 'Peinture Blanche Mate', 18500, 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Produit 3 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1572981779307-38f8b0456222?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Tuyaux PVC">
                            <div class="card-body">
                                <h5 class="card-title">Tuyaux PVC 100mm</h5>
                                <p class="card-text">Tuyaux PVC pour évacuation d'eau, diamètre 100mm, longueur 2m.</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">8.000 gnf</span>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(3, 'Tuyaux PVC 100mm', 8000, 'https://images.unsplash.com/photo-1572981779307-38f8b0456222?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Produit 4 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Câbles électriques">
                            <div class="card-body">
                                <h5 class="card-title">Câbles Électriques 2.5mm²</h5>
                                <p class="card-text">Câbles cuivre rigide pour installations électriques, 100m rouleau.</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">45.000 gnf</span>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(4, 'Câbles Électriques 2.5mm²', 45000, 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Produit 5 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <span class="product-badge new">Nouveau</span>
                            <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Carreaux de céramique">
                            <div class="card-body">
                                <h5 class="card-title">Carreaux Céramique 30x30</h5>
                                <p class="card-text">Carreaux de céramique pour sol et mur, lot de 1m².</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">12.000 gnf</span>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(5, 'Carreaux Céramique 30x30', 12000, 'https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Produit 6 -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <span class="product-badge sale">Promo</span>
                            <img src="https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80" 
                                 class="product-image" alt="Perceuse visseuse">
                            <div class="card-body">
                                <h5 class="card-title">Perceuse Visseuse Sans Fil</h5>
                                <p class="card-text">Perceuse-visseuse 18V avec batterie lithium, livrée avec coffret.</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="product-price">65.000 fcfa</span>
                                        <small class="product-old-price d-block">75.000 gnf</small>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <button class="btn btn-buy" onclick="addToCart(6, 'Perceuse Visseuse Sans Fil', 65000, 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80')">
                                    <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panier -->
            <div class="col-lg-3">
                <div class="cart-sidebar">
                    <h4 class="mb-4">
                        <i class="fas fa-shopping-cart me-2 text-danger"></i>Mon Panier
                    </h4>
                    
                    <div id="cartItems">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                            <p>Votre panier est vide</p>
                        </div>
                    </div>
                    
                    <div id="cartSummary" style="display: none;">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total:</span>
                            <span id="cartSubtotal">0 gnf</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Livraison:</span>
                            <span id="cartShipping">5.000 gnf</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="cart-total">Total:</span>
                            <span class="cart-total" id="cartTotal">0 gnf</span>
                        </div>
                        
                        <button class="btn btn-buy w-100 mb-3" onclick="checkout()">
                            <i class="fas fa-credit-card me-2"></i>Passer la commande
                        </button>
                        
                        <button class="btn btn-outline-secondary w-100" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>Vider le panier
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Gestion du panier
        let cart = [];

        function addToCart(id, name, price, image) {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    image: image,
                    quantity: 1
                });
            }
            
            updateCartDisplay();
            showAlert('success', `${name} ajouté au panier !`);
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCartDisplay();
        }

        function updateQuantity(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(id);
                } else {
                    updateCartDisplay();
                }
            }
        }

        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const cartSummary = document.getElementById('cartSummary');
            const cartSubtotal = document.getElementById('cartSubtotal');
            const cartTotal = document.getElementById('cartTotal');
            
            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                        <p>Votre panier est vide</p>
                    </div>
                `;
                cartSummary.style.display = 'none';
            } else {
                let subtotal = 0;
                let cartHTML = '';
                
                cart.forEach(item => {
                    subtotal += item.price * item.quantity;
                    cartHTML += `
                        <div class="cart-item">
                            <div class="d-flex align-items-center mb-2">
                                <img src="${item.image}" class="rounded me-2" width="40" height="40" alt="${item.name}">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">${item.name}</h6>
                                    <small class="text-muted">${item.price.toLocaleString()} fcfa</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${item.id})">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, -1)">-</button>
                                    <button type="button" class="btn btn-outline-secondary" disabled>${item.quantity}</button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(${item.id}, 1)">+</button>
                                </div>
                                <strong>${(item.price * item.quantity).toLocaleString()} fcfa</strong>
                            </div>
                        </div>
                    `;
                });
                
                cartItems.innerHTML = cartHTML;
                cartSubtotal.textContent = subtotal.toLocaleString() + ' fcfa';
                cartTotal.textContent = (subtotal + 5000).toLocaleString() + ' fcfa';
                cartSummary.style.display = 'block';
            }
            
            // Mettre à jour le compteur dans l'en-tête
            updateCartCounter();
        }

        function updateCartCounter() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            const counter = document.querySelector('.cart-sidebar h4');
            if (totalItems > 0) {
                counter.innerHTML = `<i class="fas fa-shopping-cart me-2 text-danger"></i>Mon Panier <span class="badge bg-danger">${totalItems}</span>`;
            } else {
                counter.innerHTML = `<i class="fas fa-shopping-cart me-2 text-danger"></i>Mon Panier`;
            }
        }

        function clearCart() {
            if (confirm('Êtes-vous sûr de vouloir vider votre panier ?')) {
                cart = [];
                updateCartDisplay();
                showAlert('info', 'Panier vidé !');
            }
        }

        function checkout() {
            if (cart.length === 0) {
                showAlert('warning', 'Votre panier est vide !');
                return;
            }
            
            // Simulation de processus de commande
            showAlert('success', 'Commande passée avec succès ! Redirection...');
            
            setTimeout(() => {
                alert('Merci pour votre commande ! Un email de confirmation vous sera envoyé.');
                cart = [];
                updateCartDisplay();
            }, 2000);
        }

        function showAlert(type, message) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alert.style.top = '20px';
            alert.style.right = '20px';
            alert.style.zIndex = '9999';
            alert.style.minWidth = '300px';
            alert.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 3000);
        }

        // Recherche et filtres
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const categoryFilter = document.getElementById('categoryFilter');
            const sortFilter = document.getElementById('sortFilter');
            
            searchInput.addEventListener('input', performSearch);
            categoryFilter.addEventListener('change', performSearch);
            sortFilter.addEventListener('change', performSearch);
            
            function performSearch() {
                const searchTerm = searchInput.value.toLowerCase();
                const category = categoryFilter.value;
                
                const products = document.querySelectorAll('.col-xl-4');
                let visibleCount = 0;
                
                products.forEach(product => {
                    const title = product.querySelector('.card-title').textContent.toLowerCase();
                    const description = product.querySelector('.card-text').textContent.toLowerCase();
                    
                    const matchesSearch = !searchTerm || 
                        title.includes(searchTerm) || 
                        description.includes(searchTerm);
                    
                    // Dans une vraie application, vous auriez un attribut data-category
                    const matchesCategory = category === 'Toutes les catégories';
                    
                    if (matchesSearch && matchesCategory) {
                        product.style.display = 'block';
                        visibleCount++;
                    } else {
                        product.style.display = 'none';
                    }
                });
                
                document.getElementById('productsCount').textContent = visibleCount;
            }
            
            // Animation au chargement
            const products = document.querySelectorAll('.col-xl-4');
            products.forEach((product, index) => {
                product.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>