<?php
// get_similar_books.php - Récupérer les livres similaires
header('Content-Type: application/json');
require_once '../config.php';

$bookId = isset($_GET['book_id']) ? (int)$_GET['book_id'] : 0;

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de livre invalide']);
    exit;
}

try {
    $db = getDBConnection();
    
    // Récupérer l'auteur du livre actuel
    $stmt = $db->prepare("SELECT auteur FROM Livres WHERE id = :id");
    $stmt->bindParam(':id', $bookId, PDO::PARAM_INT);
    $stmt->execute();
    
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        echo json_encode(['success' => false, 'message' => 'Livre non trouvé']);
        exit;
    }
    
    // Récupérer d'autres livres du même auteur (excluant le livre actuel)
    $stmt = $db->prepare("SELECT id, titre, auteur, maison_edition, nombre_exemplaire 
                         FROM Livres 
                         WHERE auteur = :auteur AND id != :id 
                         ORDER BY titre ASC 
                         LIMIT 3");
    $stmt->bindParam(':auteur', $book['auteur']);
    $stmt->bindParam(':id', $bookId, PDO::PARAM_INT);
    $stmt->execute();
    
    $similarBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $similarBooks
    ]);
    
} catch (PDOException $e) {
    error_log("Erreur get_similar_books: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}