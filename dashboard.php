<?php
// Dashboard - shown after login
include 'functions.php';
startSession();
requireLogin();
header('Content-Type: text/html; charset=utf-8');

$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELAY - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script>var saved=localStorage.getItem('relay-theme')||'dark';document.documentElement.setAttribute('data-bs-theme',saved);</script>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-5" style="max-width:560px;">

    <?php
    $msg = getFlash('success');
    if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Profile card -->
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center gap-4 p-4">
            <div class="avatar-circle <?= avatarColor($user['id']) ?>"
                 style="width:64px;height:64px;font-size:1.4rem;flex-shrink:0;">
                <?= e($user['initials']) ?>
            </div>
            <div>
                <h5 class="mb-1 fw-bold"><?= e($user['prenom'] . ' ' . $user['nom']) ?></h5>
                <div class="text-muted"><?= e($user['email']) ?></div>
                <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?> mt-1">
                    <?= e($user['role']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="d-grid gap-2">
        <a href="settings.php" class="btn btn-outline-primary">
            <i class="bi bi-gear-fill me-2"></i>Account Settings
        </a>

        <form method="POST" action="logout.php">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-outline-secondary w-100">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
