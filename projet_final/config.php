<?php
// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliotheque_projet_semaine_6');
define('DB_USER', 'root');
define('DB_PASS', '');

// Mode debug (true = affiche les erreurs SQL dans le navigateur)
define('DEBUG_MODE', true);

/*Connexion PDO à la base
 */
function getDBConnection() {
    static $db = null; // Pour garder la même connexion
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8";
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Active les erreurs PDO
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Mode fetch par défaut
                PDO::ATTR_EMULATE_PREPARES => false, // Prépare réellement les requêtes
            ]);
        } catch (PDOException $e) {
            if (DEBUG_MODE) {
                die("Erreur de connexion : " . $e->getMessage());
            } else {
                die("Erreur de connexion à la base de données.");
            }
        }
    }
    return $db;
}

/**
 * Nettoyage des entrées utilisateur
 */
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>
