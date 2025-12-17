<?php
// add_to_wishlist.php - Ajouter un livre à la liste de lecture
header('Content-Type: application/json');
session_start();

require_once '../config.php';

// Vérifier que l'utilisateur est "connecté" (simulation avec session)
if (!isset($_SESSION['user_id'])) {
    // Pour la démo, créer un ID utilisateur fictif
    $_SESSION['user_id'] = 1;
    $_SESSION['wishlist'] = [];
}

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);
$bookId = isset($data['bookId']) ? (int)$data['bookId'] : 0;

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de livre invalide']);
    exit;
}

// Vérifier que le livre existe
try {
    $db = getDBConnection();
    $stmt = $db->prepare("SELECT id FROM Livres WHERE id = :id");
    $stmt->bindParam(':id', $bookId, PDO::PARAM_INT);
    $stmt->execute();
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Livre non trouvé']);
        exit;
    }
    
    // Ajouter à la wishlist de session (simulation)
    if (!in_array($bookId, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $bookId;
    }
    
    echo json_encode(['success' => true, 'message' => 'Livre ajouté à la liste']);
    
} catch (PDOException $e) {
    error_log("Erreur add_to_wishlist: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}