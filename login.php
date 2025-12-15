<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Styles pour le formulaire de connexion */
        .form-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid #f0f0f0;
            transition: all 0.4s ease;
            margin: 2rem 0;
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #3498db, #2c3e50, #e74c3c);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-container:hover {
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .form-container h2 {
            color: #2c3e50;
            font-weight: 800;
            margin-bottom: 2rem;
            font-size: 2.2rem;
            text-align: center;
            position: relative;
            padding-bottom: 1rem;
        }

        .form-container h2::after {
            content: '';
            display: block;
            width: 80px;
            height: 5px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            margin: 0.8rem auto 0;
            border-radius: 3px;
            animation: expandWidth 1s ease-out;
        }

        @keyframes expandWidth {
            from { width: 0; }
            to { width: 80px; }
        }

        .form-label {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.7rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .form-label i {
            margin-right: 0.5rem;
            color: #3498db;
            font-size: 1.1rem;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.85rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.3rem rgba(52, 152, 219, 0.15), 
                        inset 0 2px 4px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #6c757d;
            opacity: 0.7;
            font-weight: 400;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.4);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:active {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        /* Bouton de retour */
        .btn-back {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(52, 152, 219, 0.3);
            color: #3498db;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            position: absolute;
            top: 2rem;
            left: 2rem;
            z-index: 10;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-back:hover {
            background: #3498db;
            border-color: #3498db;
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
            text-decoration: none;
        }

        .btn-back:active {
            transform: translateX(-2px);
        }

        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.4rem;
            font-size: 0.875rem;
            color: #e74c3c;
            font-weight: 600;
            padding-left: 0.5rem;
            border-left: 3px solid #e74c3c;
            background: #fdf2f2;
            padding: 0.5rem 0.8rem;
            border-radius: 0 5px 5px 0;
        }

        .is-invalid {
            border-color: #e74c3c !important;
            background: #fdf2f2 !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 0.3rem rgba(231, 76, 60, 0.15) !important;
        }

        /* Indicateur de chargement */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            top: 50%;
            left: 50%;
            margin: -11px 0 0 -11px;
            border: 3px solid #ffffff;
            border-radius: 50%;
            border-right-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Styles responsifs */
        @media (max-width: 768px) {
            .form-container {
                padding: 2rem;
                margin: 1rem;
            }
            
            .form-container h2 {
                font-size: 1.75rem;
            }
            
            .btn-back {
                position: relative;
                top: auto;
                left: auto;
                margin-bottom: 1.5rem;
                align-self: flex-start;
            }
            
            .btn-primary {
                padding: 0.85rem 1.5rem;
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .form-container {
                padding: 1.5rem 1.2rem;
            }
            
            .form-container h2 {
                font-size: 1.5rem;
            }
            
            .form-control {
                padding: 0.75rem 1rem;
            }
            
            .btn-back {
                padding: 0.5rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        /* Animation des champs */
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

        .form-group {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 1rem;">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5 position-relative">
                <!-- Bouton de retour vers l'accueil -->
                <a href="index.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
                </a>
                
                <div class="form-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Connexion
                    </h2>
                    <form id="loginForm" method="POST" action="auth.php">
                        <input type="hidden" name="action" value="login">
                        <div class="mb-3 form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Adresse email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="votre@email.com" required>
                            <div class="invalid-feedback">
                                Veuillez entrer une adresse email valide.
                            </div>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Mot de passe
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Votre mot de passe" required>
                            <div class="invalid-feedback">
                                Le mot de passe est requis.
                            </div>
                        </div>
                        <div class="mb-3 form-check form-group">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3" id="loginBtn">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </button>
                        <div class="text-center">
                            <p class="mb-0">
                                Pas encore de compte ? 
                                <a href="index.php?page=register" class="fw-bold">Créer un compte</a>
                            </p>
                            <a href="#" class="text-muted small">Mot de passe oublié ?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // JavaScript pour la validation du formulaire
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const loginBtn = document.getElementById('loginBtn');
            
            // Réinitialiser les états d'erreur
            email.classList.remove('is-invalid');
            password.classList.remove('is-invalid');
            
            let isValid = true;
            
            // Validation de l'email
            if (!email.value || !isValidEmail(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            }
            
            // Validation du mot de passe
            if (!password.value) {
                password.classList.add('is-invalid');
                isValid = false;
            }
            
            if (isValid) {
                loginBtn.classList.add('btn-loading');
                loginBtn.disabled = true;
                this.submit();
            }
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        // Animation d'entrée des champs
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach((input, index) => {
                input.style.animationDelay = `${index * 0.1}s`;
            });
            
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // Effet de focus amélioré
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
    </script>
</body>
</html>