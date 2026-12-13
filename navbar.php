<?php
// Shared navigation bar
$user = $user ?? currentUser();
?>
<nav class="navbar navbar-expand-md navbar-dark bg-primary shadow-sm" style="height:56px;">
    <div class="container-fluid px-3">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="bi bi-person-circle me-1"></i> RELAY
        </a>

        <?php if ($user): ?>
        <div class="d-flex align-items-center gap-2 ms-auto">

            <!-- User initials badge -->
            <div class="avatar-circle <?= avatarColor($user['id']) ?> d-none d-sm-flex"
                 style="width:32px;height:32px;font-size:.7rem;"
                 title="<?= e($user['prenom'] . ' ' . $user['nom']) ?>">
                <?= e($user['initials']) ?>
            </div>

            <span class="text-white d-none d-md-inline small">
                <?= e($user['prenom'] . ' ' . $user['nom']) ?>
            </span>

            <a href="settings.php" class="btn btn-sm btn-outline-light" title="Settings">
                <i class="bi bi-gear-fill"></i>
            </a>

            <!-- Dark/light theme toggle -->
            <button id="theme-toggle" class="btn btn-sm btn-outline-light" title="Toggle theme">
                <i class="bi bi-sun-fill"></i>
            </button>

            <!-- Logout -->
            <form method="POST" action="logout.php" class="mb-0">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-lg-inline ms-1">Logout</span>
                </button>
            </form>

        </div>
        <?php endif; ?>
    </div>
</nav>
