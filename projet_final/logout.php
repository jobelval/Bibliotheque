<?php
// logout.php - Déconnexion de l'administration
session_start();
session_unset();
session_destroy();

header('Location: index.php');
exit;