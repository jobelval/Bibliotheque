<?php
// wishlist.php - Page de liste de lecture
require_once 'config.php';

// Démarrer la session pour gérer la wishlist temporaire
session_start();

// Initialiser la wishlist si elle n'existe pas
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$wishlistItems = [];

try {
    $db = getDBConnection();
    
    if (!empty($_SESSION['wishlist'])) {
        // Convertir les IDs en chaîne pour la requête SQL
        $placeholders = implode(',', array_fill(0, count($_SESSION['wishlist']), '?'));
        
        $stmt = $db->prepare("SELECT * FROM Livres WHERE id IN ($placeholders)");
        $stmt->execute($_SESSION['wishlist']);
        $wishlistItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
} catch (PDOException $e) {
    error_log("Erreur wishlist: " . $e->getMessage());
    $error = "Une erreur s'est produite lors du chargement de votre liste.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Liste de Lecture - BiblioTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/wishlist.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'partials/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="wishlist-header">
                <h1 class="page-title">Ma Liste de Lecture</h1>
                <p class="wishlist-count"><?= count($wishlistItems) ?> livre(s) dans votre liste</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <?php if (count($wishlistItems) > 0): ?>
                <div class="wishlist-grid">
                    <?php foreach ($wishlistItems as $book): ?>
                        <div class="wishlist-item" data-book-id="<?= $book['id'] ?>">
                            <div class="wishlist-cover">
                                <div class="cover-placeholder">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                            
                            <div class="wishlist-info">
                                <h3 class="wishlist-title"><?= htmlspecialchars($book['titre']) ?></h3>
                                <p class="wishlist-author"><?= htmlspecialchars($book['auteur']) ?></p>
                                <p class="wishlist-publisher"><?= htmlspecialchars($book['maison_edition']) ?></p>
                                
                                <div class="wishlist-item-actions">
                                    <a href="details.php?id=<?= $book['id'] ?>" class="btn btn-outline">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                    <button class="btn btn-danger remove-from-wishlist">
                                        <i class="fas fa-trash"></i> Retirer
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="wishlist-actions">
                    <button class="btn btn-secondary" id="clearWishlist">
                        <i class="fas fa-trash-alt"></i> Vider la liste
                    </button>
                    <button class="btn btn-primary" id="exportWishlist">
                        <i class="fas fa-download"></i> Exporter la liste
                    </button>
                </div>
            <?php else: ?>
                <div class="empty-wishlist">
                    <i class="fas fa-bookmark fa-3x"></i>
                    <h2>Votre liste de lecture est vide</h2>
                    <p>Explorez notre collection et ajoutez des livres à votre liste pour les retrouver facilement.</p>
                    <a href="index.php" class="btn btn-primary">Découvrir des livres</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/wishlist.js"></script>
</body>
</html>