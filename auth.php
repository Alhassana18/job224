<?php
session_start();

if ($_POST['action'] == 'register') {
    // Simulation d'enregistrement
    // En production, vous devriez valider et sécuriser les données
    // et les stocker dans une base de données
    
    $_SESSION['user_id'] = 1;
    $_SESSION['user_firstname'] = $_POST['firstname'];
    $_SESSION['user_lastname'] = $_POST['lastname'];
    $_SESSION['user_email'] = $_POST['email'];
    $_SESSION['user_phone'] = $_POST['phone'];
    $_SESSION['user_profession'] = $_POST['profession'];
    $_SESSION['user_location'] = $_POST['location'];
    $_SESSION['user_gender'] = $_POST['gender'];
    $_SESSION['user_birthdate'] = $_POST['birthdate'];
    
    // Déterminer le rôle en fonction de l'email ou d'autres critères
    $role = 'artisan'; // Rôle par défaut
    
    // Si l'email est celui de l'admin, attribuer le rôle admin
    if ($_POST['email'] == 'admin@artisanspro.com') {
        $role = 'admin';
    } elseif ($_POST['profession'] == 'employeur') {
        $role = 'employeur';
    }
    
    $_SESSION['user_role'] = $role;
    
    // Gestion de l'upload de photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $allowedExtensions = ['jpg','jpeg','png','gif','webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        $originalName = $_FILES['photo']['name'];
        $tmpPath = $_FILES['photo']['tmp_name'];
        $size = (int) $_FILES['photo']['size'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/','_', pathinfo($originalName, PATHINFO_FILENAME));
        if (in_array($ext, $allowedExtensions, true) && $size <= $maxSize) {
            $file_name = time() . '_' . $safeBase . '.' . $ext;
            if (move_uploaded_file($tmpPath, $upload_dir . $file_name)) {
                $_SESSION['user_photo'] = 'uploads/' . $file_name;
            } else {
                $_SESSION['user_photo'] = 'https://via.placeholder.com/150';
            }
        } else {
            $_SESSION['user_photo'] = 'https://via.placeholder.com/150';
        }
    } else {
        $_SESSION['user_photo'] = 'https://via.placeholder.com/150';
    }
    
    // Redirection en fonction du rôle
    if ($role == 'admin') {
        header('Location: index.php?page=admin');
    } else {
        header('Location: index.php?page=login');
    }
    exit;
    
} elseif ($_POST['action'] == 'login') {
    // Simulation de connexion
    // En production, vous devriez vérifier les identifiants dans la base de données
    
    $email = $_POST['email'];
    $password = $_POST['password']; // À vérifier en production avec password_verify()
    
    // Déterminer le rôle et les informations en fonction de l'email
    if ($email == 'admin@artisanspro.com') {
        // Utilisateur admin
        $_SESSION['user_id'] = 1;
        $_SESSION['user_firstname'] = 'Admin';
        $_SESSION['user_lastname'] = 'System';
        $_SESSION['user_email'] = $email;
        $_SESSION['user_phone'] = '+33 1 23 45 67 89';
        $_SESSION['user_profession'] = 'Administrateur';
        $_SESSION['user_location'] = 'Paris';
        $_SESSION['user_gender'] = 'male';
        $_SESSION['user_birthdate'] = '1980-01-01';
        $_SESSION['user_photo'] = 'https://via.placeholder.com/150';
        $_SESSION['user_role'] = 'admin';
        
        // Redirection vers la page admin
        header('Location: index.php?page=admin');
        
    } else {
        // Utilisateur normal (artisan ou employeur)
        $_SESSION['user_id'] = 2;
        $_SESSION['user_firstname'] = 'Jean';
        $_SESSION['user_lastname'] = 'Dupont';
        $_SESSION['user_email'] = $email;
        $_SESSION['user_phone'] = '01 23 45 67 89';
        $_SESSION['user_profession'] = 'Plombier';
        $_SESSION['user_location'] = 'Paris';
        $_SESSION['user_gender'] = 'male';
        $_SESSION['user_birthdate'] = '1985-05-15';
        $_SESSION['user_photo'] = 'https://via.placeholder.com/150';
        $_SESSION['user_role'] = 'artisan'; // ou 'employeur' selon votre logique
        
        // Redirection vers le tableau de bord normal
        header('Location: index.php?page=dashboard');
    }
    exit;
}
?>