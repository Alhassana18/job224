<?php
// Récupérer l'ID de l'artisan depuis l'URL
$artisan_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Données des artisans (simulées - en production, ça viendrait de la base de données)
$artisans = [
    1 => [
        'name' => 'Boubacar',
        'metier' => 'Plombier Certifié',
        'location' => 'Daka',
        'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80',
        'rating' => 4.5,
        'avis' => 24,
        'specialties' => ['Chauffage', 'Sanitaire', 'Dépannage'],
        'projets' => 156,
        'experience' => 5,
        'satisfaction' => 98,
        'description' => 'Plombier expérimenté avec plus de 5 ans d\'expérience. Spécialisé dans la rénovation et la dépannage. Je m\'engage à fournir un travail de qualité avec des matériaux durables.',
        'email' => 'boubacar.plombier@example.com',
        'phone' => '+224 61 23 45 67',
        'disponibilite' => 'Disponible',
        'certifications' => ['Certification Plomberie', 'Sécurité chantier'],
        'langues' => ['Français', 'Pular']
    ],
    2 => [
        'name' => 'Ousmane',
        'metier' => 'Électricienne Experte',
        'location' => 'Bambaya',
        'image' => 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80',
        'rating' => 5.0,
        'avis' => 18,
        'specialties' => ['Tableau électrique', 'Éclairage', 'Domotique'],
        'projets' => 89,
        'experience' => 3,
        'satisfaction' => 100,
        'description' => 'Électricienne passionnée par son métier, je maîtrise les installations domestiques et industrielles. Je garantis un travail aux normes et une installation sécurisée.',
        'email' => 'ousmane.electricien@example.com',
        'phone' => '+224 62 34 56 78',
        'disponibilite' => 'Disponible',
        'certifications' => ['Certification Électricité BTP', 'Normes NFC 15-100'],
        'langues' => ['Français', 'Soussou']
    ],
    3 => [
        'name' => 'Aliou',
        'metier' => 'Peintre Décorateur',
        'location' => 'Safatou',
        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=500&q=80',
        'rating' => 4.0,
        'avis' => 32,
        'specialties' => ['Intérieur', 'Extérieur', 'Décoration'],
        'projets' => 214,
        'experience' => 8,
        'satisfaction' => 96,
        'description' => 'Peintre décorateur avec un sens aigu du détail. Je transforme vos intérieurs avec soin et précision. Spécialiste des finitions et des effets décoratifs.',
        'email' => 'aliou.peintre@example.com',
        'phone' => '+224 63 45 67 89',
        'disponibilite' => 'Disponible la semaine prochaine',
        'certifications' => ['Certification Peinture Bâtiment', 'Environnement et sécurité'],
        'langues' => ['Français', 'Malinké']
    ]
];

// Récupérer les données de l'artisan
$artisan = $artisans[$artisan_id] ?? $artisans[1];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil de <?php echo $artisan['name']; ?> - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
        }

        .profile-avatar {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border-left: 5px solid #27ae60;
        }

        .stat-card {
            text-align: center;
            padding: 1.5rem;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #27ae60;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #6c757d;
            font-weight: 600;
        }

        .specialty-badge {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin: 0.2rem;
            display: inline-block;
        }

        .certification-badge {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            margin: 0.2rem;
            display: inline-block;
        }

        .btn-contact {
            background: linear-gradient(135deg, #27ae60, #229954);
            border: none;
            border-radius: 10px;
            color: white;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-contact:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }

        .rating-stars {
            margin-bottom: 1rem;
        }

        .star {
            color: #f39c12;
            font-size: 1.5rem;
            margin: 0 2px;
        }

        .availability-badge {
            background: #27ae60;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-item i {
            width: 30px;
            color: #27ae60;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .profile-avatar {
                width: 150px;
                height: 150px;
            }
            
            .profile-header {
                padding: 2rem 0;
            }
        }
    </style>
</head>
<body>
    <!-- En-tête du profil -->
    <header class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 text-center text-md-start">
                    <div class="d-flex align-items-center mb-3">
                        <a href="index.php?page=artisans" class="btn btn-light me-3">
                            <i class="fas fa-arrow-left me-2"></i>Retour aux artisans
                        </a>
                        <h1 class="page-title mb-0">Profil Artisan</h1>
                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-4">
                <div class="col-md-4 text-center">
                    <img src="<?php echo $artisan['image']; ?>" class="profile-avatar" alt="<?php echo $artisan['name']; ?>">
                </div>
                <div class="col-md-8 text-center text-md-start text-white">
                    <h2 class="mb-2"><?php echo $artisan['name']; ?></h2>
                    <h4 class="mb-3"><?php echo $artisan['metier']; ?></h4>
                    <p class="mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <strong><?php echo $artisan['location']; ?></strong>
                    </p>
                    <div class="rating-stars mb-3">
                        <?php
                        $fullStars = floor($artisan['rating']);
                        $hasHalfStar = ($artisan['rating'] - $fullStars) > 0;
                        
                        for ($i = 0; $i < $fullStars; $i++) {
                            echo '<i class="fas fa-star star"></i>';
                        }
                        
                        if ($hasHalfStar) {
                            echo '<i class="fas fa-star-half-alt star"></i>';
                        }
                        
                        $emptyStars = 5 - ceil($artisan['rating']);
                        for ($i = 0; $i < $emptyStars; $i++) {
                            echo '<i class="far fa-star star"></i>';
                        }
                        ?>
                        <span class="rating-value ms-2"><?php echo $artisan['rating']; ?></span>
                        <span class="rating-count">(<?php echo $artisan['avis']; ?> avis)</span>
                    </div>
                    <span class="availability-badge">
                        <i class="fas fa-check-circle me-2"></i><?php echo $artisan['disponibilite']; ?>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- À propos -->
                <div class="profile-card">
                    <h3 class="mb-4">
                        <i class="fas fa-user me-2 text-success"></i>À propos
                    </h3>
                    <p class="lead"><?php echo $artisan['description']; ?></p>
                </div>

                <!-- Spécialités -->
                <div class="profile-card">
                    <h3 class="mb-4">
                        <i class="fas fa-tools me-2 text-success"></i>Spécialités
                    </h3>
                    <div class="specialties">
                        <?php foreach ($artisan['specialties'] as $specialty): ?>
                            <span class="specialty-badge"><?php echo $specialty; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Certifications -->
                <div class="profile-card">
                    <h3 class="mb-4">
                        <i class="fas fa-award me-2 text-success"></i>Certifications
                    </h3>
                    <div class="certifications">
                        <?php foreach ($artisan['certifications'] as $certification): ?>
                            <span class="certification-badge"><?php echo $certification; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale -->
            <div class="col-lg-4">
                <!-- Statistiques -->
                <div class="profile-card">
                    <h4 class="mb-4">Statistiques</h4>
                    <div class="row">
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $artisan['projets']; ?></div>
                                <div class="stat-label">Projets</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $artisan['experience']; ?></div>
                                <div class="stat-label">Ans exp.</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $artisan['satisfaction']; ?>%</div>
                                <div class="stat-label">Satisfaction</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $artisan['avis']; ?></div>
                                <div class="stat-label">Avis</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact -->
                <div class="profile-card">
                    <h4 class="mb-4">Contact</h4>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong><br>
                            <?php echo $artisan['email']; ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Téléphone</strong><br>
                            <?php echo $artisan['phone']; ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Localisation</strong><br>
                            <?php echo $artisan['location']; ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-language"></i>
                        <div>
                            <strong>Langues parlées</strong><br>
                            <?php echo implode(', ', $artisan['langues']); ?>
                        </div>
                    </div>
                    
                    <button class="btn btn-contact w-100 mt-3" data-bs-toggle="modal" data-bs-target="#contactModal">
                        <i class="fas fa-paper-plane me-2"></i>Contacter l'artisan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de contact -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="contactModalLabel">
                        <i class="fas fa-envelope me-2"></i>Contacter <?php echo $artisan['name']; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="contactForm">
                        <div class="mb-3">
                            <label class="form-label">Votre nom</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Votre email</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Votre téléphone</label>
                            <input type="tel" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="4" placeholder="Décrivez votre projet..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type de projet</label>
                            <select class="form-select">
                                <option>Rénovation</option>
                                <option>Nouvelle installation</option>
                                <option>Dépannage</option>
                                <option>Devis</option>
                                <option>Autre</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-success">
                        <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Simulation d'envoi du formulaire de contact
            const contactBtn = document.querySelector('.modal-footer .btn-success');
            if (contactBtn) {
                contactBtn.addEventListener('click', function() {
                    alert('Votre message a été envoyé à <?php echo $artisan['name']; ?> !');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('contactModal'));
                    modal.hide();
                });
            }
        });
    </script>
</body>
</html>