<?php
// Account settings - change password or delete account
include 'db.php';
include 'classes.php';
include 'functions.php';
startSession();
requireLogin();
header('Content-Type: text/html; charset=utf-8');

$user   = currentUser();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $action = post('action');

    if ($action === 'change_password') {
        $current = trim($_POST['current_password'] ?? '');
        $new     = trim($_POST['new_password']     ?? '');
        $confirm = trim($_POST['confirm_password'] ?? '');

        $row = Utilisateur::findById($conn, $user['id']);

        if (!$row) {
            $errors['current'] = 'Account not found. Please log in again.';
        } elseif (!password_verify($current, $row['password'])) {
            $errors['current'] = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $errors['new'] = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $errors['confirm'] = 'Passwords do not match.';
        } else {
            Utilisateur::changePassword($conn, $user['id'], $new);
            flash('success', 'Password updated successfully.');
            redirect('settings.php');
        }

    } elseif ($action === 'delete_account') {
        $confirmPw = trim($_POST['confirm_delete_password'] ?? '');
        $row       = Utilisateur::findById($conn, $user['id']);

        if (!$row) {
            // Account already gone — just destroy session and redirect
            $_SESSION = [];
            session_destroy();
            redirect('login.php');
        } elseif (!password_verify($confirmPw, $row['password'])) {
            $errors['delete'] = 'Password is incorrect.';
        } else {
            Utilisateur::delete($conn, $user['id']);
            $_SESSION = [];
            session_destroy();
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELAY - Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script>var saved=localStorage.getItem('relay-theme')||'dark';document.documentElement.setAttribute('data-bs-theme',saved);</script>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-4" style="max-width:560px;">

    <?php
    $msg = getFlash('success');
    if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <h2 class="mb-4"><i class="bi bi-gear-fill me-2"></i>Settings</h2>

    <!-- Profile card -->
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="avatar-circle <?= avatarColor($user['id']) ?>"
                 style="width:50px;height:50px;font-size:1rem;">
                <?= e($user['initials']) ?>
            </div>
            <div>
                <div class="fw-semibold"><?= e($user['prenom'] . ' ' . $user['nom']) ?></div>
                <div class="text-muted small"><?= e($user['email']) ?></div>
                <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?> mt-1">
                    <?= e($user['role']) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Change password -->
    <div class="card mb-4">
        <div class="card-header fw-semibold">
            <i class="bi bi-key-fill me-2"></i>Change Password
        </div>
        <div class="card-body">
            <form method="POST" action="settings.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="change_password">

                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control <?= isset($errors['current']) ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errors['current'])): ?>
                        <div class="invalid-feedback"><?= e($errors['current']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password"
                           class="form-control <?= isset($errors['new']) ? 'is-invalid' : '' ?>"
                           required minlength="8">
                    <?php if (isset($errors['new'])): ?>
                        <div class="invalid-feedback"><?= e($errors['new']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password"
                           class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>" required>
                    <?php if (isset($errors['confirm'])): ?>
                        <div class="invalid-feedback"><?= e($errors['confirm']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Save Password</button>
            </form>
        </div>
    </div>

    <!-- Delete account -->
    <div class="card border-danger">
        <div class="card-header fw-semibold text-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Delete Account
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">
                This permanently deletes your account. This action cannot be undone.
            </p>

            <?php if (isset($errors['delete'])): ?>
                <div class="alert alert-danger"><?= e($errors['delete']) ?></div>
            <?php endif; ?>

            <button type="button" class="btn btn-outline-danger"
                    data-bs-toggle="collapse" data-bs-target="#delete-form">
                Delete My Account
            </button>

            <div class="collapse mt-3" id="delete-form">
                <form method="POST" action="settings.php"
                      onsubmit="return confirm('Are you sure? This cannot be undone.')">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="delete_account">
                    <div class="mb-3">
                        <label class="form-label small">Confirm your password</label>
                        <input type="password" name="confirm_delete_password"
                               class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Yes, Delete My Account</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="dashboard.php" class="text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
