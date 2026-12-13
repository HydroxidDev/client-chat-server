<?php
include 'db.php';
include 'classes.php';
include 'functions.php';
startSession();
header('Content-Type: text/html; charset=utf-8');

if (currentUser()) redirect('dashboard.php');

$errPrenom = $errNom = $errEmail = $errPass = $errConfirm = '';
$prenom = $nom = $email = '';

if (isset($_POST['submit'])) {
    checkCsrf();

    $prenom   = post('prenom');
    $nom      = post('nom');
    $email    = post('email');
    $password = post('password');
    $confirm  = post('confirm');

    if (empty($prenom)) $errPrenom = 'First name is required.';
    if (empty($nom))    $errNom    = 'Last name is required.';

    if (empty($email)) {
        $errEmail = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errEmail = 'Invalid email address.';
    } elseif (Utilisateur::findByEmail($conn, $email)) {
        $errEmail = 'This email is already taken.';
    }

    if (empty($password)) {
        $errPass = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errPass = 'Password must be at least 8 characters.';
    }

    // Only check confirm if password itself is valid
    if (!$errPass && $password !== $confirm) {
        $errConfirm = 'Passwords do not match.';
    }

    if (!$errPrenom && !$errNom && !$errEmail && !$errPass && !$errConfirm) {
        $newUser = new Utilisateur($prenom, $nom, $email, $password);
        $newId   = $newUser->save($conn);

        if (!$newId) {
            $errEmail = 'Could not create account. Please try again.';
        } else {
            $row = Utilisateur::findById($conn, $newId);
            loginUser($row);
            flash('success', 'Welcome to RELAY, ' . e($prenom) . '!');
            redirect('dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELAY - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <script>
        var saved = localStorage.getItem('relay-theme') || 'dark';
        document.documentElement.setAttribute('data-bs-theme', saved);
    </script>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="card shadow" style="width:100%;max-width:420px;">
    <div class="card-body p-4">

        <div class="text-center mb-4">
            <i class="bi bi-person-circle fs-1 text-primary"></i>
            <h4 class="fw-bold mt-1">RELAY</h4>
        </div>

        <h5 class="mb-3">Create Account</h5>

        <form method="POST">
            <?= csrfField() ?>

            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="prenom"
                       class="form-control <?= $errPrenom ? 'is-invalid' : '' ?>"
                       value="<?= e($prenom) ?>" required>
                <?php if ($errPrenom): ?>
                    <div class="invalid-feedback"><?= e($errPrenom) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="nom"
                       class="form-control <?= $errNom ? 'is-invalid' : '' ?>"
                       value="<?= e($nom) ?>" required>
                <?php if ($errNom): ?>
                    <div class="invalid-feedback"><?= e($errNom) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control <?= $errEmail ? 'is-invalid' : '' ?>"
                       value="<?= e($email) ?>" required>
                <?php if ($errEmail): ?>
                    <div class="invalid-feedback"><?= e($errEmail) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control <?= $errPass ? 'is-invalid' : '' ?>"
                       required minlength="8">
                <?php if ($errPass): ?>
                    <div class="invalid-feedback"><?= e($errPass) ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm"
                       class="form-control <?= $errConfirm ? 'is-invalid' : '' ?>" required>
                <?php if ($errConfirm): ?>
                    <div class="invalid-feedback"><?= e($errConfirm) ?></div>
                <?php endif; ?>
            </div>

            <button name="submit" type="submit" class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
            Already have an account? <a href="login.php">Sign in</a>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
