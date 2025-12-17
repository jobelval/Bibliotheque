<?php
// admin.php - Interface d'administration complète
require_once 'config.php';

// Démarrer la session
session_start();

// Vérifier l'accès administrateur
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit;
}

// Initialiser la connexion à la base de données
try {
    $db = getDBConnection();
} catch (Exception $e) {
    die("Erreur de connexion à la base de données: " . (DEBUG_MODE ? $e->getMessage() : ''));
}

// Gestion des actions CRUD
$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Traitement des formulaires
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_book'])) {
        addBook($_POST, $db);
    } elseif (isset($_POST['edit_book'])) {
        editBook($_POST, $db);
    } elseif (isset($_POST['delete_book'])) {
        deleteBook($id, $db);
    } elseif (isset($_POST['add_reader'])) {
        addReader($_POST, $db);
    } elseif (isset($_POST['delete_reader'])) {
        deleteReader($id, $db);
    } elseif (isset($_POST['add_loan'])) {
        addLoan($_POST, $db);
    } elseif (isset($_POST['return_loan'])) {
        returnLoan($id, $db);
    } elseif (isset($_POST['delete_loan'])) {
        deleteLoan($id, $db);
    }
}

// Récupérer les données pour l'affichage
try {    
    // Livres
    $booksQuery = "SELECT * FROM Livres ORDER BY titre ASC";
    $booksStmt = $db->query($booksQuery);
    $books = $booksStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Lecteurs
    $readersQuery = "SELECT * FROM Lecteurs ORDER BY nom, prenom ASC";
    $readersStmt = $db->query($readersQuery);
    $readers = $readersStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Tous les emprunts
    $allLoansQuery = "SELECT 
        ll.id,
        ll.id_livre,
        ll.id_lecteur,
        ll.date_emprunt,
        ll.date_retour,
        l.titre as titre_livre,
        l.auteur as auteur_livre,
        lect.nom as nom_lecteur,
        lect.prenom as prenom_lecteur
    FROM Liste_Lecture ll
    JOIN Livres l ON ll.id_livre = l.id
    JOIN Lecteurs lect ON ll.id_lecteur = lect.id
    ORDER BY ll.date_emprunt DESC";

    $allLoansStmt = $db->query($allLoansQuery);
    $allLoans = $allLoansStmt->fetchAll(PDO::FETCH_ASSOC);
    
    
    // Statistiques
    $statsQuery = "SELECT 
                    COUNT(*) as total_books,
                    SUM(nombre_exemplaire) as total_copies,
                    (SELECT COUNT(*) FROM Lecteurs) as total_readers
                  FROM Livres";
    $statsStmt = $db->query($statsQuery);
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
    
} catch (PDOException $e) {
    error_log("Erreur admin: " . $e->getMessage());
    $error = "Erreur lors du chargement des données: " . (DEBUG_MODE ? $e->getMessage() : '');
}

// Fonctions CRUD
function addBook($data, $db) {
    try {
        $titre = sanitizeInput($data['titre'] ?? '');
        $auteur = sanitizeInput($data['auteur'] ?? '');
        $description = sanitizeInput($data['description'] ?? '');
        $maison_edition = sanitizeInput($data['maison_edition'] ?? '');
        $nombre_exemplaire = isset($data['nombre_exemplaire']) ? (int)$data['nombre_exemplaire'] : 0;
        
        if (empty($titre) || empty($auteur) || $nombre_exemplaire < 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires'];
            return false;
        }
        
        $stmt = $db->prepare("INSERT INTO Livres (titre, auteur, description, maison_edition, nombre_exemplaire) 
                             VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire)");
        
        $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':description' => $description,
            ':maison_edition' => $maison_edition,
            ':nombre_exemplaire' => $nombre_exemplaire
        ]);
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Livre ajouté avec succès'];
        header('Location: admin.php');
        exit;
        
    } catch (PDOException $e) {
        error_log("Erreur addBook: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de l\'ajout du livre: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function editBook($data, $db) {
    try {
        $id = (int)($data['id'] ?? 0);
        $titre = sanitizeInput($data['titre'] ?? '');
        $auteur = sanitizeInput($data['auteur'] ?? '');
        $description = sanitizeInput($data['description'] ?? '');
        $maison_edition = sanitizeInput($data['maison_edition'] ?? '');
        $nombre_exemplaire = isset($data['nombre_exemplaire']) ? (int)$data['nombre_exemplaire'] : 0;
        
        if ($id <= 0 || empty($titre) || empty($auteur) || $nombre_exemplaire < 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires'];
            return false;
        }
        
        $stmt = $db->prepare("UPDATE Livres SET titre = :titre, auteur = :auteur, description = :description, 
                             maison_edition = :maison_edition, nombre_exemplaire = :nombre_exemplaire 
                             WHERE id = :id");
        
        $stmt->execute([
            ':id' => $id,
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':description' => $description,
            ':maison_edition' => $maison_edition,
            ':nombre_exemplaire' => $nombre_exemplaire
        ]);
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Livre modifié avec succès'];
        header('Location: admin.php');
        exit;
        
    } catch (PDOException $e) {
        error_log("Erreur editBook: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de la modification du livre: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function deleteBook($id, $db) {
    try {
        $stmt = $db->prepare("DELETE FROM Livres WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Livre supprimé avec succès'];
        header('Location: admin.php');
        exit;
        
    } catch (PDOException $e) {
        error_log("Erreur deleteBook: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression du livre: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function addReader($data, $db) {
    try {
        $nom = sanitizeInput($data['nom'] ?? '');
        $prenom = sanitizeInput($data['prenom'] ?? '');
        $email = sanitizeInput($data['email'] ?? '');
        
        if (empty($nom) || empty($prenom) || empty($email)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires'];
            return false;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Format d\'email invalide'];
            return false;
        }
        
        $stmt = $db->prepare("INSERT INTO Lecteurs (nom, prenom, email) 
                             VALUES (:nom, :prenom, :email)");
        
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email
        ]);
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Lecteur ajouté avec succès'];
        header('Location: admin.php#readers');
        exit;
        
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Cet email est déjà utilisé par un autre lecteur'];
        } else {
            error_log("Erreur addReader: " . $e->getMessage());
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de l\'ajout du lecteur: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        }
        return false;
    }
}

function deleteReader($id, $db) {
    try {
        $stmt = $db->prepare("DELETE FROM Lecteurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Lecteur supprimé avec succès'];
        header('Location: admin.php#readers');
        exit;
        
    } catch (PDOException $e) {
        error_log("Erreur deleteReader: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression du lecteur: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function addLoan($data, $db) {
    try {
        $lecteur_id = (int)($data['lecteur_id'] ?? 0);
        $livre_id = (int)($data['livre_id'] ?? 0);
        $date_emprunt = $data['date_emprunt'] ?? '';
        $date_retour = $data['date_retour'] ?? null;
        
        if ($lecteur_id <= 0 || $livre_id <= 0 || empty($date_emprunt)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires'];
            return false;
        }
        
        // Vérifier si le livre est disponible
        $checkBook = $db->prepare("SELECT nombre_exemplaire FROM Livres WHERE id = :livre_id");
        $checkBook->execute([':livre_id' => $livre_id]);
        $book = $checkBook->fetch();
        
        if (!$book || $book['nombre_exemplaire'] <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Ce livre n\'est pas disponible'];
            return false;
        }
        
        $db->beginTransaction();
        
        if ($date_retour) {
            // Si une date de retour est spécifiée, insérer avec date_retour
            $stmt = $db->prepare("INSERT INTO Liste_Lecture (id_livre, id_lecteur, date_emprunt, date_retour) 
                                 VALUES (:livre_id, :lecteur_id, :date_emprunt, :date_retour)");
            
            $stmt->execute([
                ':livre_id' => $livre_id,
                ':lecteur_id' => $lecteur_id,
                ':date_emprunt' => $date_emprunt,
                ':date_retour' => $date_retour
            ]);
        } else {
            // Si aucune date de retour n'est spécifiée, insérer sans date_retour
            $stmt = $db->prepare("INSERT INTO Liste_Lecture (id_livre, id_lecteur, date_emprunt) 
                                 VALUES (:livre_id, :lecteur_id, :date_emprunt)");
            
            $stmt->execute([
                ':livre_id' => $livre_id,
                ':lecteur_id' => $lecteur_id,
                ':date_emprunt' => $date_emprunt
            ]);
        }
        
        $updateBook = $db->prepare("UPDATE Livres SET nombre_exemplaire = nombre_exemplaire - 1 WHERE id = :livre_id");
        $updateBook->execute([':livre_id' => $livre_id]);
        
        $db->commit();
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Emprunt enregistré avec succès'];
        header('Location: admin.php#loans');
        exit;
        
    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Erreur addLoan: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de l\'enregistrement de l\'emprunt: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function returnLoan($id, $db) {
    try {
        $db->beginTransaction();
        
        $getLoan = $db->prepare("SELECT id_livre FROM Liste_Lecture WHERE id = :id AND date_retour IS NULL");
        $getLoan->execute([':id' => $id]);
        $loan = $getLoan->fetch();
        
        if (!$loan) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Emprunt non trouvé ou déjà retourné'];
            return false;
        }
        
        $stmt = $db->prepare("UPDATE Liste_Lecture SET date_retour = CURDATE() WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $updateBook = $db->prepare("UPDATE Livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = :livre_id");
        $updateBook->execute([':livre_id' => $loan['id_livre']]);
        
        $db->commit();
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Livre marqué comme retourné'];
        
        header('Location: admin.php#loans');
        exit;
        
    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Erreur returnLoan: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors du retour du livre: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}

function deleteLoan($id, $db) {
    try {
        $getLoan = $db->prepare("SELECT id_livre, date_retour FROM Liste_Lecture WHERE id = :id");
        $getLoan->execute([':id' => $id]);
        $loan = $getLoan->fetch();
        
        if (!$loan) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Emprunt non trouvé'];
            return false;
        }
        
        $db->beginTransaction();
        
        if (!$loan['date_retour']) {
            $updateBook = $db->prepare("UPDATE Livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = :livre_id");
            $updateBook->execute([':livre_id' => $loan['id_livre']]);
        }
        
        $stmt = $db->prepare("DELETE FROM Liste_Lecture WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $db->commit();
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Emprunt supprimé avec succès'];
        header('Location: admin.php#loans');
        exit;
        
    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Erreur deleteLoan: " . $e->getMessage());
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression de l\'emprunt: ' . (DEBUG_MODE ? $e->getMessage() : '')];
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - BiblioTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link href="https://fonts.googleapis.comcss2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-warning {
            background: #f39c12;
            color: white;
            border: none;
        }
        .btn-warning:hover {
            background: #e67e22;
        }
    </style>
</head>
<body>
    <?php include 'partials/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <div class="admin-header">
                <h1 class="page-title">Administration</h1>
                <p class="admin-subtitle">Gestion complète de la bibliothèque</p>
            </div>

            <?php if (isset($_SESSION['flash'])): ?>
                <div class="flash-message flash-<?= $_SESSION['flash']['type'] ?>">
                    <i class="fas fa-<?= $_SESSION['flash']['type'] === 'success' ? 'check' : 'exclamation' ?>-circle"></i>
                    <span><?= $_SESSION['flash']['message'] ?></span>
                    <button class="flash-close">&times;</button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <section class="admin-dashboard">
                <h2>Tableau de bord</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $stats['total_books'] ?? 0 ?></h3>
                            <p>Livres</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-copy"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $stats['total_copies'] ?? 0 ?></h3>
                            <p>Exemplaires</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?= $stats['total_readers'] ?? 0 ?></h3>
                            <p>Lecteurs</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-section" id="books">
                <div class="section-header">
                    <h2>Gestion des Livres</h2>
                    <button class="btn btn-primary" id="addBookBtn">
                        <i class="fas fa-plus"></i> Ajouter un livre
                    </button>
                </div>

                <div class="book-form-container" id="bookForm" style="display: none;">
                    <h3>Ajouter un nouveau livre</h3>
                    <form method="POST" class="book-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="titre">Titre *</label>
                                <input type="text" id="titre" name="titre" required 
                                       placeholder="Titre du livre">
                            </div>
                            <div class="form-group">
                                <label for="auteur">Auteur *</label>
                                <input type="text" id="auteur" name="auteur" required
                                       placeholder="Nom de l'auteur">
                            </div>
                            <div class="form-group">
                                <label for="maison_edition">Maison d'édition</label>
                                <input type="text" id="maison_edition" name="maison_edition"
                                       placeholder="Nom de l'éditeur">
                            </div>
                            <div class="form-group">
                                <label for="nombre_exemplaire">Exemplaires *</label>
                                <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" 
                                       min="0" required placeholder="Nombre d'exemplaires">
                            </div>
                            <div class="form-group full-width">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="4"
                                          placeholder="Description du livre"></textarea>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelBookBtn">Annuler</button>
                            <button type="submit" name="add_book" class="btn btn-primary">Ajouter</button>
                        </div>
                    </form>
                </div>

                <div class="book-edit-container" id="bookEditForm" style="display: none;">
                    <h3>Modifier un livre</h3>
                    <form method="POST" class="book-form">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="edit_titre">Titre *</label>
                                <input type="text" id="edit_titre" name="titre" required 
                                       placeholder="Titre du livre">
                            </div>
                            <div class="form-group">
                                <label for="edit_auteur">Auteur *</label>
                                <input type="text" id="edit_auteur" name="auteur" required
                                       placeholder="Nom de l'auteur">
                            </div>
                            <div class="form-group">
                                <label for="edit_maison_edition">Maison d'édition</label>
                                <input type="text" id="edit_maison_edition" name="maison_edition"
                                       placeholder="Nom de l'éditeur">
                            </div>
                            <div class="form-group">
                                <label for="edit_nombre_exemplaire">Exemplaires *</label>
                                <input type="number" id="edit_nombre_exemplaire" name="nombre_exemplaire" 
                                       min="0" required placeholder="Nombre d'exemplaires">
                            </div>
                            <div class="form-group full-width">
                                <label for="edit_description">Description</label>
                                <textarea id="edit_description" name="description" rows="4"
                                          placeholder="Description du livre"></textarea>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelEditBookBtn">Annuler</button>
                            <button type="submit" name="edit_book" class="btn btn-primary">Modifier</button>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Éditeur</th>
                                <th>Exemplaires</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($books)): ?>
                                <?php foreach ($books as $book): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($book['titre']) ?></td>
                                        <td><?= htmlspecialchars($book['auteur']) ?></td>
                                        <td><?= htmlspecialchars($book['maison_edition']) ?></td>
                                        <td>
                                            <span class="badge <?= $book['nombre_exemplaire'] > 0 ? 'badge-success' : 'badge-danger' ?>">
                                                <?= $book['nombre_exemplaire'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-warning edit-book-btn" 
                                                        data-id="<?= $book['id'] ?>"
                                                        data-titre="<?= htmlspecialchars($book['titre']) ?>"
                                                        data-auteur="<?= htmlspecialchars($book['auteur']) ?>"
                                                        data-description="<?= htmlspecialchars($book['description']) ?>"
                                                        data-maison_edition="<?= htmlspecialchars($book['maison_edition']) ?>"
                                                        data-nombre_exemplaire="<?= $book['nombre_exemplaire'] ?>">
                                                    <i class="fas fa-edit"></i> Modifier
                                                </button>
                                                <form method="POST" action="admin.php?action=delete&id=<?= $book['id'] ?>" 
                                                      class="delete-form" onsubmit="return confirm('Supprimer définitivement ce livre?')">
                                                    <button type="submit" name="delete_book" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Aucun livre trouvé</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-section" id="readers">
                <div class="section-header">
                    <h2>Gestion des Lecteurs</h2>
                    <button class="btn btn-primary" id="addReaderBtn">
                        <i class="fas fa-plus"></i> Ajouter un lecteur
                    </button>
                </div>

                <div class="reader-form-container" id="readerForm" style="display: none;">
                    <h3>Ajouter un nouveau lecteur</h3>
                    <form method="POST" class="reader-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nom">Nom *</label>
                                <input type="text" id="nom" name="nom" required
                                       placeholder="Nom du lecteur">
                            </div>
                            <div class="form-group">
                                <label for="prenom">Prénom *</label>
                                <input type="text" id="prenom" name="prenom" required
                                       placeholder="Prénom du lecteur">
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required
                                       placeholder="email@exemple.com">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelReaderBtn">Annuler</button>
                            <button type="submit" name="add_reader" class="btn btn-primary">Ajouter</button>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($readers)): ?>
                                <?php foreach ($readers as $reader): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($reader['nom']) ?></td>
                                        <td><?= htmlspecialchars($reader['prenom']) ?></td>
                                        <td><?= htmlspecialchars($reader['email']) ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <form method="POST" action="admin.php?action=delete_reader&id=<?= $reader['id'] ?>" 
                                                      class="delete-form" onsubmit="return confirm('Supprimer définitivement ce lecteur?')">
                                                    <button type="submit" name="delete_reader" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Aucun lecteur trouvé</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-section" id="loans">
                <div class="section-header">
                    <h2>Gestion des Emprunts</h2>
                    <button class="btn btn-primary" id="addLoanBtn">
                        <i class="fas fa-plus"></i> Nouvel emprunt
                    </button>
                </div>

                <div class="loan-form-container" id="loanForm" style="display: none;">
                    <h3>Enregistrer un nouvel emprunt</h3>
                    <form method="POST" class="loan-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="lecteur_id">Lecteur *</label>
                                <select id="lecteur_id" name="lecteur_id" required>
                                    <option value="">Sélectionner un lecteur</option>
                                    <?php foreach ($readers as $reader): ?>
                                        <option value="<?= $reader['id'] ?>">
                                            <?= htmlspecialchars($reader['prenom'] . ' ' . $reader['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="livre_id">Livre *</label>
                                <select id="livre_id" name="livre_id" required>
                                    <option value="">Sélectionner un livre</option>
                                    <?php foreach ($books as $book): ?>
                                        <?php if ($book['nombre_exemplaire'] > 0): ?>
                                            <option value="<?= $book['id'] ?>">
                                                <?= htmlspecialchars($book['titre']) ?> (<?= $book['auteur'] ?>)
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date_emprunt">Date d'emprunt *</label>
                                <input type="date" id="date_emprunt" name="date_emprunt" 
                                       value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="date_retour">Date de retour (optionnel)</label>
                                <input type="date" id="date_retour" name="date_retour">
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" id="cancelLoanBtn">Annuler</button>
                            <button type="submit" name="add_loan" class="btn btn-primary">Enregistrer l'emprunt</button>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Livre</th>
                                <th>Auteur</th>
                                <th>Lecteur</th>
                                <th>Date emprunt</th>
                                <th>Date retour</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($allLoans)): ?>
                                <?php foreach ($allLoans as $loan): ?>
                                    <tr>
                                        <td><?= $loan['id'] ?></td>
                                        <td><?= htmlspecialchars($loan['titre_livre']) ?></td>
                                        <td><?= htmlspecialchars($loan['auteur_livre']) ?></td>
                                        <td><?= htmlspecialchars($loan['prenom_lecteur'] . ' ' . $loan['nom_lecteur']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loan['date_emprunt'])) ?></td>
                                        <td>
                                            <?php if ($loan['date_retour']): ?>
                                                <?= date('d/m/Y', strtotime($loan['date_retour'])) ?>
                                            <?php else: ?>
                                                <span class="badge badge-warning">En cours</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if (!$loan['date_retour']): ?>
                                                    <form method="POST" action="admin.php?action=return_loan&id=<?= $loan['id'] ?>" 
                                                          class="return-form">
                                                        <button type="submit" name="return_loan" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i> Retour
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" action="admin.php?action=delete_loan&id=<?= $loan['id'] ?>" 
                                                      class="delete-form" onsubmit="return confirm('Supprimer cet emprunt?')">
                                                    <button type="submit" name="delete_loan" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Aucun emprunt enregistré</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <?php include 'partials/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des formulaires
            const forms = {
                book: { btn: 'addBookBtn', form: 'bookForm', cancel: 'cancelBookBtn' },
                reader: { btn: 'addReaderBtn', form: 'readerForm', cancel: 'cancelReaderBtn' },
                loan: { btn: 'addLoanBtn', form: 'loanForm', cancel: 'cancelLoanBtn' }
            };

            for (const [key, value] of Object.entries(forms)) {
                const btn = document.getElementById(value.btn);
                const form = document.getElementById(value.form);
                const cancel = document.getElementById(value.cancel);

                if (btn && form) {
                    btn.addEventListener('click', () => {
                        form.style.display = form.style.display === 'none' ? 'block' : 'none';
                        // Cacher les autres formulaires
                        for (const otherKey in forms) {
                            if (otherKey !== key) {
                                const otherForm = document.getElementById(forms[otherKey].form);
                                if (otherForm) otherForm.style.display = 'none';
                            }
                        }
                        // Cacher aussi le formulaire d'édition
                        document.getElementById('bookEditForm').style.display = 'none';
                    });
                }

                if (cancel && form) {
                    cancel.addEventListener('click', () => {
                        form.style.display = 'none';
                    });
                }
            }

            // Gestion de la modification des livres
            const editBookButtons = document.querySelectorAll('.edit-book-btn');
            const bookEditForm = document.getElementById('bookEditForm');
            const cancelEditBookBtn = document.getElementById('cancelEditBookBtn');

            if (editBookButtons && bookEditForm) {
                editBookButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        // Remplir le formulaire avec les données du livre
                        document.getElementById('edit_id').value = this.dataset.id;
                        document.getElementById('edit_titre').value = this.dataset.titre;
                        document.getElementById('edit_auteur').value = this.dataset.auteur;
                        document.getElementById('edit_description').value = this.dataset.description;
                        document.getElementById('edit_maison_edition').value = this.dataset.maison_edition;
                        document.getElementById('edit_nombre_exemplaire').value = this.dataset.nombre_exemplaire;
                        
                        // Afficher le formulaire de modification
                        bookEditForm.style.display = 'block';
                        
                        // Cacher les autres formulaires
                        document.getElementById('bookForm').style.display = 'none';
                        document.getElementById('readerForm').style.display = 'none';
                        document.getElementById('loanForm').style.display = 'none';
                    });
                });
            }

            if (cancelEditBookBtn && bookEditForm) {
                cancelEditBookBtn.addEventListener('click', function() {
                    bookEditForm.style.display = 'none';
                });
            }

            // Fermer les messages flash
            document.querySelectorAll('.flash-close').forEach(button => {
                button.addEventListener('click', function() {
                    this.parentElement.style.display = 'none';
                });
            });
        });
    </script>
</body>
</html>