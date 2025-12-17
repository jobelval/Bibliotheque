<?php
// remove_from_wishlist.php - Retirer un livre de la liste de lecture
header('Content-Type: application/json');
session_start();

require_once '../config.php';

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);
$bookId = isset($data['bookId']) ? (int)$data['bookId'] : 0;

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de livre invalide']);
    exit;
}

// Retirer de la wishlist de session
if (isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = array_filter($_SESSION['wishlist'], function($id) use ($bookId) {
        return $id != $bookId;
    });
    
    // Réindexer le tableau
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
}

echo json_encode(['success' => true, 'message' => 'Livre retiré de la liste']);