<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Plateforme Artisans-Employeurs</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Styles pour le formulaire d'inscription */
        .form-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 2.5rem 3rem;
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

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.85rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus, .form-select:focus {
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

        /* Styles pour les champs de mot de passe */
        .password-strength {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .password-strength.weak .password-strength-bar {
            background: #e74c3c;
            width: 33%;
        }

        .password-strength.medium .password-strength-bar {
            background: #f39c12;
            width: 66%;
        }

        .password-strength.strong .password-strength-bar {
            background: #27ae60;
            width: 100%;
        }

        .password-match {
            font-size: 0.85rem;
            margin-top: 0.3rem;
            font-weight: 500;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .password-match.valid {
            color: #27ae60;
            opacity: 1;
        }

        .password-match.invalid {
            color: #e74c3c;
            opacity: 1;
        }

        /* Styles pour le champ fichier */
        .file-upload-container {
            position: relative;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
            cursor: pointer;
        }

        .file-upload-container:hover {
            border-color: #3498db;
            background: #e3f2fd;
        }

        .file-upload-container.dragover {
            border-color: #3498db;
            background: #bbdefb;
            transform: scale(1.02);
        }

        .file-upload-icon {
            font-size: 2.5rem;
            color: #3498db;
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

        #photo {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .preview-container {
            margin-top: 1rem;
            text-align: center;
            display: none;
        }

        .preview-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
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

        /* Styles responsifs */
        @media (max-width: 768px) {
            .form-container {
                padding: 2rem 2.5rem;
            }
            
            .form-container h2 {
                font-size: 2rem;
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
            
            .form-control, .form-select {
                padding: 0.75rem 1rem;
            }
            
            .btn-back {
                padding: 0.5rem 1.2rem;
                font-size: 0.9rem;
            }
            
            .file-upload-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 1rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8 position-relative">
                <!-- Bouton de retour vers l'accueil -->
                <a href="index.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Retour à l'accueil
                </a>
                
                <div class="form-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-user-plus me-2"></i>Créer un compte
                    </h2>
                    
                    <form id="registerForm" method="POST" action="auth.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="register">
                        <!-- Informations personnelles -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname" class="form-label">
                                        <i class="fas fa-user me-2"></i>Nom
                                    </label>
                                    <input type="text" class="form-control" id="lastname" name="lastname" 
                                           placeholder="Votre nom" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre nom.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname" class="form-label">
                                        <i class="fas fa-user me-2"></i>Prénom
                                    </label>
                                    <input type="text" class="form-control" id="firstname" name="firstname" 
                                           placeholder="Votre prénom" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre prénom.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Coordonnées -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Adresse email
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="votre@email.com" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer une adresse email valide.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">
                                        <i class="fas fa-phone me-2"></i>Téléphone
                                    </label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           placeholder="+33 1 23 45 67 89" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer un numéro de téléphone valide.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mot de passe -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="Votre mot de passe" required>
                                    <div class="password-strength">
                                        <div class="password-strength-bar"></div>
                                    </div>
                                    <div class="invalid-feedback">
                                        Le mot de passe doit contenir au moins 8 caractères.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                                    </label>
                                    <input type="password" class="form-control" id="confirm_password" 
                                           name="confirm_password" placeholder="Confirmer le mot de passe" required>
                                    <div class="password-match"></div>
                                    <div class="invalid-feedback">
                                        Les mots de passe ne correspondent pas.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations supplémentaires -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="birthdate" class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Date de naissance
                                    </label>
                                    <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                                    <div class="invalid-feedback">
                                        Vous devez avoir au moins 18 ans.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gender" class="form-label">
                                        <i class="fas fa-venus-mars me-2"></i>Sexe
                                    </label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Sélectionner</option>
                                        <option value="male">Homme</option>
                                        <option value="female">Femme</option>
                                        <option value="other">Autre</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez sélectionner votre sexe.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Profession et localisation -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="profession" class="form-label">
                                        <i class="fas fa-briefcase me-2"></i>Métier
                                    </label>
                                    <select class="form-select" id="profession" name="profession" required>
                                        <option value="">Sélectionner votre métier</option>
                                        <option value="plombier">Plombier</option>
                                        <option value="electricien">Électricien</option>
                                        <option value="peintre">Peintre</option>
                                        <option value="maçon">Maçon</option>
                                        <option value="menuisier">Menuisier</option>
                                        <option value="carreleur">Carreleur</option>
                                        <option value="employeur">Employeur (pas d'artisan)</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez sélectionner votre métier.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="location" class="form-label">
                                        <i class="fas fa-map-marker-alt me-2"></i>Localité
                                    </label>
                                    <input type="text" class="form-control" id="location" name="location" 
                                           placeholder="Ville, Code postal" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre localité.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Photo de profil -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-camera me-2"></i>Photo de profil
                            </label>
                            <div class="file-upload-container" id="fileUploadContainer">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="file-upload-text">
                                    Cliquez pour télécharger ou glissez-déposez
                                </div>
                                <div class="file-upload-hint">
                                    PNG, JPG, JPEG - Max 5MB
                                </div>
                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                            </div>
                            <div class="preview-container" id="previewContainer">
                                <img src="" class="preview-image" id="previewImage" alt="Aperçu de la photo">
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="removeImage">
                                        <i class="fas fa-trash me-1"></i>Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Conditions d'utilisation -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    J'accepte les <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">conditions d'utilisation</a> 
                                    et la <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">politique de confidentialité</a>
                                </label>
                                <div class="invalid-feedback">
                                    Vous devez accepter les conditions d'utilisation.
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de soumission -->
                        <button type="submit" class="btn btn-primary w-100 py-3" id="registerBtn">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>

                        <!-- Lien vers la connexion -->
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Déjà un compte ? 
                                <a href="index.php?page=login" class="fw-bold">Se connecter</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // JavaScript pour les fonctionnalités avancées du formulaire
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const fileUploadContainer = document.getElementById('fileUploadContainer');
            const photoInput = document.getElementById('photo');
            const previewContainer = document.getElementById('previewContainer');
            const previewImage = document.getElementById('previewImage');
            const removeImageBtn = document.getElementById('removeImage');
            const registerBtn = document.getElementById('registerBtn');

            // Validation du mot de passe en temps réel
            password.addEventListener('input', function() {
                validatePasswordStrength(this.value);
                validatePasswordMatch();
            });

            confirmPassword.addEventListener('input', validatePasswordMatch);

            // Gestion de l'upload de fichier
            fileUploadContainer.addEventListener('click', function() {
                photoInput.click();
            });

            fileUploadContainer.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            fileUploadContainer.addEventListener('dragleave', function() {
                this.classList.remove('dragover');
            });

            fileUploadContainer.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                if (e.dataTransfer.files.length) {
                    photoInput.files = e.dataTransfer.files;
                    handleFileSelect(e.dataTransfer.files[0]);
                }
            });

            photoInput.addEventListener('change', function() {
                if (this.files.length) {
                    handleFileSelect(this.files[0]);
                }
            });

            removeImageBtn.addEventListener('click', function() {
                photoInput.value = '';
                previewContainer.style.display = 'none';
                fileUploadContainer.style.display = 'block';
            });

            // Soumission du formulaire
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                if (validateForm()) {
                    registerBtn.classList.add('btn-loading');
                    registerBtn.disabled = true;
                    form.submit();
                }
            });

            function validatePasswordStrength(password) {
                const strengthBar = document.querySelector('.password-strength-bar');
                const strengthContainer = document.querySelector('.password-strength');
                
                let strength = 0;
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/\d/)) strength++;
                if (password.match(/[^a-zA-Z\d]/)) strength++;
                
                strengthContainer.className = 'password-strength';
                if (strength > 0) {
                    strengthContainer.classList.add(
                        strength === 1 ? 'weak' : 
                        strength <= 3 ? 'medium' : 'strong'
                    );
                }
            }

            function validatePasswordMatch() {
                const matchIndicator = document.querySelector('.password-match');
                if (confirmPassword.value && password.value !== confirmPassword.value) {
                    matchIndicator.textContent = 'Les mots de passe ne correspondent pas';
                    matchIndicator.className = 'password-match invalid';
                    confirmPassword.classList.add('is-invalid');
                } else if (confirmPassword.value) {
                    matchIndicator.textContent = 'Les mots de passe correspondent';
                    matchIndicator.className = 'password-match valid';
                    confirmPassword.classList.remove('is-invalid');
                }
            }

            function handleFileSelect(file) {
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.style.display = 'block';
                        fileUploadContainer.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            }

            function validateForm() {
                let isValid = true;
                
                // Validation simple pour la démo
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                return isValid;
            }

            // Animation d'entrée des champs
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>