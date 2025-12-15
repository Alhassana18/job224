<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="dashboard-card">
                <h3 class="mb-4">Mon profil</h3>
                <div class="d-flex align-items-center mb-4">
                    <img src="<?php echo htmlspecialchars($_SESSION['user_photo'] ?? 'https://via.placeholder.com/150'); ?>" class="profile-img me-3" alt="Photo de profil">
                    <div>
                        <h5 class="mb-1"><?php echo htmlspecialchars(($_SESSION['user_firstname'] ?? '').' '.($_SESSION['user_lastname'] ?? '')); ?></h5>
                        <div class="text-muted">
                            <?php echo htmlspecialchars($_SESSION['user_profession'] ?? ''); ?> - <?php echo htmlspecialchars($_SESSION['user_location'] ?? ''); ?>
                        </div>
                        <div class="small">
                            <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>
                        </div>
                        <div class="small">
                            <i class="fas fa-phone me-2"></i><?php echo htmlspecialchars($_SESSION['user_phone'] ?? ''); ?>
                        </div>
                    </div>
                </div>
                <a href="index.php?page=dashboard" class="btn btn-primary">Retour au tableau de bord</a>
            </div>
        </div>
    </div>
    
</div>

