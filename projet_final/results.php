<?php
// results.php - Page de résultats de recherche
require_once 'config.php';

// Récupérer et valider le terme de recherche
$query = isset($_GET['query']) ? sanitizeInput($_GET['query']) : '';
$filter = isset($_GET['filter']) ? sanitizeInput($_GET['filter']) : 'all';

// Déterminer le titre de la page en fonction de la recherche
$pageTitle = $query ? "Résultats pour \"$query\"" : "Tous les livres";

try {
    $db = getDBConnection();
    
    // Construction de la requête en fonction des filtres
    $sql = "SELECT id, titre, auteur, description, maison_edition, nombre_exemplaire 
            FROM Livres 
            WHERE 1=1";
    
    $params = [];
    
    if ($query) {
        switch ($filter) {
            case 'title':
                $sql .= " AND titre LIKE :query";
                break;
            case 'author':
                $sql .= " AND auteur LIKE :query";
                break;
            case 'publisher':
                $sql .= " AND maison_edition LIKE :query";
                break;
            default:
                $sql .= " AND (titre LIKE :query OR auteur LIKE :query OR maison_edition LIKE :query)";
                break;
        }
        $params[':query'] = "%$query%";
    }
    
    $sql .= " ORDER BY titre ASC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erreur recherche: " . $e->getMessage());
    $error = "Une erreur s'est produite lors de la recherche.";
    $books = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - BiblioTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/results.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header (identique à index.php) -->
    <?php include 'partials/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="results-header">
                <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
                <p class="results-count"><?= count($books) ?> livre(s) trouvé(s)</p>
                
                <!-- Formulaire de recherche (version compacte) -->
                <form class="inline-search-form" action="results.php" method="GET">
                    <div class="search-input-group compact">
                        <input type="text" name="query" value="<?= htmlspecialchars($query) ?>" 
                               placeholder="Nouvelle recherche..." class="search-input">
                        <select name="filter" class="filter-select">
                            <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Tous</option>
                            <option value="title" <?= $filter === 'title' ? 'selected' : '' ?>>Titre</option>
                            <option value="author" <?= $filter === 'author' ? 'selected' : '' ?>>Auteur</option>
                            <option value="publisher" <?= $filter === 'publisher' ? 'selected' : '' ?>>Éditeur</option>
                        </select>
                        <button type="submit" class="search-btn compact">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <?php if (count($books) > 0): ?>
                <div class="books-results-grid">
                    <?php foreach ($books as $book): ?>
                        <div class="book-card">
                            <div class="book-cover">
                                <!-- Placeholder pour couverture de livre -->
                                <div class="cover-placeholder">
                                    <i class="fas fa-book"></i>
                                </div>
                                <?php if ($book['nombre_exemplaire'] > 0): ?>
                                    <span class="availability available">Disponible</span>
                                <?php else: ?>
                                    <span class="availability unavailable">Indisponible</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="book-info">
                                <h3 class="book-title"><?= htmlspecialchars($book['titre']) ?></h3>
                                <p class="book-author"><?= htmlspecialchars($book['auteur']) ?></p>
                                <p class="book-publisher"><?= htmlspecialchars($book['maison_edition']) ?></p>
                                
                                <div class="book-actions">
                                    <a href="details.php?id=<?= $book['id'] ?>" class="btn btn-outline">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                    <?php if ($book['nombre_exemplaire'] > 0): ?>
                                        <button class="btn btn-primary add-to-wishlist" 
                                                data-book-id="<?= $book['id'] ?>">
                                            <i class="fas fa-plus"></i> Liste
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-search fa-3x"></i>
                    <h2>Aucun livre trouvé</h2>
                    <p>Essayez avec d'autres termes de recherche ou parcourez tous nos livres.</p>
                    <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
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