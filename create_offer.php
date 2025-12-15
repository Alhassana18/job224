<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}

if ($_POST['action'] == 'create_offer') {
    // Récupération des données du formulaire
    $title = trim($_POST['offerTitle']);
    $category = trim($_POST['offerCategory']);
    $location = trim($_POST['offerLocation']);
    $budget_min = floatval($_POST['offerBudgetMin']);
    $budget_max = floatval($_POST['offerBudgetMax']);
    $description = trim($_POST['offerDescription']);
    $deadline = $_POST['offerDeadline'];
    $urgency = $_POST['offerUrgency'] ?? 'medium';
    
    // Validation des données
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Le titre est obligatoire";
    }
    
    if (empty($category)) {
        $errors[] = "La catégorie est obligatoire";
    }
    
    if (empty($location)) {
        $errors[] = "La localisation est obligatoire";
    }
    
    if (empty($description)) {
        $errors[] = "La description est obligatoire";
    }
    
    if (empty($deadline)) {
        $errors[] = "La date limite est obligatoire";
    }
    
    if ($budget_min > $budget_max) {
        $errors[] = "Le budget minimum ne peut pas être supérieur au budget maximum";
    }
    
    // Si pas d'erreurs, insertion en base de données
    if (empty($errors)) {
        try {
            // Connexion à la base de données (à adapter avec vos paramètres)
            $pdo = new PDO('mysql:host=localhost;dbname=artisans_app;charset=utf8mb4', 'username', 'password');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $sql = "INSERT INTO offers (user_id, title, description, location, category, budget_min, budget_max, deadline, urgency, status) 
                    VALUES (:user_id, :title, :description, :location, :category, :budget_min, :budget_max, :deadline, :urgency, 'open')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':user_id' => $_SESSION['user_id'],
                ':title' => $title,
                ':description' => $description,
                ':location' => $location,
                ':category' => $category,
                ':budget_min' => $budget_min,
                ':budget_max' => $budget_max,
                ':deadline' => $deadline,
                ':urgency' => $urgency
            ]);
            
            $offer_id = $pdo->lastInsertId();
            
            // Gestion de l'upload d'image si fournie
            if (isset($_FILES['offerImage']) && $_FILES['offerImage']['error'] == 0) {
                $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'offers' . DIRECTORY_SEPARATOR;
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $allowedExtensions = ['jpg','jpeg','png','gif','webp'];
                $maxSize = 5 * 1024 * 1024; // 5MB
                $originalName = $_FILES['offerImage']['name'];
                $tmpPath = $_FILES['offerImage']['tmp_name'];
                $size = (int) $_FILES['offerImage']['size'];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $safeBase = preg_replace('/[^a-zA-Z0-9_-]/','_', pathinfo($originalName, PATHINFO_FILENAME));
                
                if (in_array($ext, $allowedExtensions, true) && $size <= $maxSize) {
                    $file_name = $offer_id . '_' . time() . '.' . $ext;
                    if (move_uploaded_file($tmpPath, $upload_dir . $file_name)) {
                        // Mise à jour de l'offre avec l'URL de l'image
                        $update_sql = "UPDATE offers SET image_url = :image_url WHERE id = :id";
                        $update_stmt = $pdo->prepare($update_sql);
                        $update_stmt->execute([
                            ':image_url' => 'uploads/offers/' . $file_name,
                            ':id' => $offer_id
                        ]);
                    }
                }
            }
            
            // Redirection avec message de succès
            $_SESSION['success_message'] = "Votre appel d'offres a été publié avec succès !";
            header('Location: index.php?page=offres');
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de la création de l'offre : " . $e->getMessage();
        }
    }
    
    // Si erreurs, retour au formulaire avec les erreurs
    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php?page=dashboard');
        exit;
    }
}
?>