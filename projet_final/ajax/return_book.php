<?php
// return_book.php - Marquer un livre comme retourné
header('Content-Type: application/json');
session_start();

require_once '../config.php';

// Vérifier l'accès administrateur
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit;
}

// Récupérer les données JSON
$data = json_decode(file_get_contents('php://input'), true);
$loanId = isset($data['loan_id']) ? (int)$data['loan_id'] : 0;

if ($loanId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID d\'emprunt invalide']);
    exit;
}

try {
    $db = getDBConnection();
    
    // Marquer le livre comme retourné
    $stmt = $db->prepare("UPDATE Liste_Lecture SET date_retour = CURDATE() WHERE id = :id");
    $stmt->bindParam(':id', $loanId, PDO::PARAM_INT);
    $stmt->execute();
    
    // Récupérer l'ID du livre pour mettre à jour le stock
    $stmt = $db->prepare("SELECT id_livre FROM Liste_Lecture WHERE id = :id");
    $stmt->bindParam(':id', $loanId, PDO::PARAM_INT);
    $stmt->execute();
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($loan) {
        // Incrémenter le nombre d'exemplaires disponibles
        $updateStmt = $db->prepare("UPDATE Livres SET nombre_exemplaire = nombre_exemplaire + 1 WHERE id = :livre_id");
        $updateStmt->bindParam(':livre_id', $loan['id_livre'], PDO::PARAM_INT);
        $updateStmt->execute();
    }
    
    echo json_encode(['success' => true, 'message' => 'Livre marqué comme retourné']);
    
} catch (PDOException $e) {
    error_log("Erreur return_book: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . (DEBUG_MODE ? $e->getMessage() : '')]);
}