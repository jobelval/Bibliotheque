<?php
// clear_wishlist.php - Vider la liste de lecture
header('Content-Type: application/json');
session_start();

// Vider la wishlist
$_SESSION['wishlist'] = [];

echo json_encode(['success' => true, 'message' => 'Liste vidée']);