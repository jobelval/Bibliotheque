<?php
// header.php - Version avec gestion de connexion
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="header">
    <div class="container">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="index.php" class="logo">
                    <i class="fas fa-book-open"></i>
                    <span>BiblioTech</span>
                </a>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                        Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a href="results.php" class="nav-link <?= $currentPage === 'results.php' ? 'active' : '' ?>">
                        Livres
                    </a>
                </li>
                <li class="nav-item">
                    <a href="wishlist.php" class="nav-link <?= $currentPage === 'wishlist.php' ? 'active' : '' ?>">
                        Ma liste
                    </a>
                </li>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <li class="nav-item">
                        <a href="admin.php" class="nav-link <?= $currentPage === 'admin.php' ? 'active' : '' ?>">
                            Admin
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="nav-auth">
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <span class="user-info">Connecté en tant qu'admin</span>
                    <a href="logout.php" class="btn btn-outline btn-sm">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline btn-sm">Connexion Admin</a>
                <?php endif; ?>
            </div>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </nav>
    </div>
</header>