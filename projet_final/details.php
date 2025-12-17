<?php
// details.php - Page de détails d'un livre
require_once 'config.php';

// Vérifier que l'ID du livre est présent et valide
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookId <= 0) {
    header('Location: index.php');
    exit;
}

try {
    $db = getDBConnection();
    
    // Récupérer les détails du livre
    $stmt = $db->prepare("SELECT * FROM Livres WHERE id = :id");
    $stmt->bindParam(':id', $bookId, PDO::PARAM_INT);
    $stmt->execute();
    
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        header('Location: index.php');
        exit;
    }
    
    // Vérifier si le livre est dans la liste de lecture de l'utilisateur
    // (Pour l'instant, simulation avec session, à compléter avec système d'authentification)
    session_start();
    $inWishlist = false;
    if (isset($_SESSION['wishlist']) && in_array($bookId, $_SESSION['wishlist'])) {
        $inWishlist = true;
    }
    
} catch (PDOException $e) {
    error_log("Erreur détails livre: " . $e->getMessage());
    header('Location: index.php?error=book_not_found');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($book['titre']) ?> - BiblioTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/details.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'partials/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <nav class="breadcrumb">
                <a href="index.php">Accueil</a>
                <i class="fas fa-chevron-right"></i>
                <a href="results.php">Livres</a>
                <i class="fas fa-chevron-right"></i>
                <span><?= htmlspecialchars($book['titre']) ?></span>
            </nav>

            <div class="book-detail-container">
                <div class="book-detail-cover">
                    <div class="detail-cover-placeholder">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <?php if ($book['nombre_exemplaire'] > 0): ?>
                        <span class="availability-detail available"><?= $book['nombre_exemplaire'] ?> exemplaire(s) disponible(s)</span>
                    <?php else: ?>
                        <span class="availability-detail unavailable">Indisponible</span>
                    <?php endif; ?>
                </div>

                <div class="book-detail-info">
                    <h1 class="book-detail-title"><?= htmlspecialchars($book['titre']) ?></h1>
                    <p class="book-detail-author">par <?= htmlspecialchars($book['auteur']) ?></p>
                    <p class="book-detail-publisher">Édité par <strong><?= htmlspecialchars($book['maison_edition']) ?></strong></p>

                    <div class="book-detail-actions">
                        <?php if ($book['nombre_exemplaire'] > 0): ?>
                            <?php if ($inWishlist): ?>
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-check"></i> Dans votre liste
                                </button>
                            <?php else: ?>
                                <button class="btn btn-primary add-to-wishlist-detail" 
                                        data-book-id="<?= $book['id'] ?>">
                                    <i class="fas fa-plus"></i> Ajouter à ma liste
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-outline" disabled>
                                <i class="fas fa-clock"></i> Bientôt disponible
                            </button>
                        <?php endif; ?>
                        
                        <a href="results.php?query=<?= urlencode($book['auteur']) ?>&filter=author" 
                           class="btn btn-outline">
                            <i class="fas fa-user"></i> Voir autres livres de cet auteur
                        </a>
                    </div>

                    <div class="book-detail-description">
                        <h3>Description</h3>
                        <p><?= nl2br(htmlspecialchars($book['description'] ?? 'Aucune description disponible.')) ?></p>
                    </div>

                    <div class="book-meta-info">
                        <div class="meta-item">
                            <span class="meta-label">ISBN:</span>
                            <span class="meta-value">Non spécifié</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Pages:</span>
                            <span class="meta-value">Non spécifié</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Langue:</span>
                            <span class="meta-value">Français</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/wishlist.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bookId = <?= $bookId ?>;
            loadSimilarBooks(bookId);
        });

        function loadSimilarBooks(bookId) {
            fetch(`ajax/get_similar_books.php?book_id=${bookId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displaySimilarBooks(data.data);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                });
        }

        function displaySimilarBooks(books) {
            const container = document.getElementById('similarBooks');
            // Implémentation de l'affichage des livres similaires
        }
    </script>
</body>
</html>