<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header avec navigation -->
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
                    <li class="nav-item"><a href="index.php" class="nav-link active">Accueil</a></li>
                    <li class="nav-item"><a href="wishlist.php" class="nav-link">Ma liste</a></li>
                    <li class="nav-item"><a href="admin.php" class="nav-link">Admin</a></li>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Bienvenue à la Bibliothèque en Ligne</h1>
                <p class="hero-description">
                    Découvrez notre vaste collection de livres, explorez différents genres et 
                    constituez votre liste de lecture personnelle. Tout cela, accessible d'un simple clic.
                </p>
                <a href="#search-section" class="btn btn-primary">Commencer l'exploration</a>
            </div>
            <div class="hero-image">
                <img src="assets/images/hero-books.jpg" alt="Collection de livres" class="img-fluid">
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section id="search-section" class="search-section">
        <div class="container">
            <h2 class="section-title">Rechercher un livre</h2>
            <p class="section-subtitle">Trouvez le livre parfait par titre, auteur ou éditeur</p>
            
            <form id="searchForm" class="search-form" action="results.php" method="GET">
                <div class="search-input-group">
                    <input type="text" name="query" id="searchInput" class="search-input" 
                           placeholder="Titre, auteur, ou maison d'édition..." required>
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        <span>Rechercher</span>
                    </button>
                </div>
                
                <div class="search-filters">
                    <div class="filter-group">
                        <label for="filter-type" class="filter-label">Filtrer par :</label>
                        <select name="filter" id="filter-type" class="filter-select">
                            <option value="all">Tous les champs</option>
                            <option value="title">Titre</option>
                            <option value="author">Auteur</option>
                            <option value="publisher">Maison d'édition</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Pourquoi choisir BiblioTech ?</h2>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h3>Collection Extensive</h3>
                    <p>Accédez à des milliers de livres couvrant tous les genres et sujets.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Liste de Souhaits</h3>
                    <p>Enregistrez vos livres préférés pour les retrouver facilement plus tard.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Accessible Partout</h3>
                    <p>Votre bibliothèque vous suit sur tous vos appareils, à tout moment.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>BiblioTech</h4>
                    <p>Votre porte d'entrée vers un monde de connaissances et d'avantages littéraires.</p>
                </div>
                
                <div class="footer-section">
                    <h4>Liens Rapides</h4>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="wishlist.php">Ma liste</a></li>
                        <li><a href="admin.php">Espace admin</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: contact@bibliotech.fr</p>
                    <p>Téléphone: +509 36 57 1545</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 BiblioTech. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        
        function displayFeaturedBooks(books) {
            // Implémentation pour afficher les livres
            const container = document.getElementById('featuredBooks');
            // Code pour générer le HTML des livres...
        }
        
        function initScrollAnimations() {
            // Implémentation des animations au défilement
            // Utilisation de l'API Intersection Observer pour plus de performance
        }
    </script>
</body>
</html>