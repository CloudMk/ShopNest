<?php
function getDBConnection() {
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $dbName = 'shopnest';

    $conn = new mysqli($host, $user, $password, $dbName);

    if ($conn->connect_error) {
        // ✅ Ne pas faire de echo/die ici → on laisse la gestion à l'appelant
        throw new Exception("Erreur de connexion à la base de données : " . $conn->connect_error);
    }

    return $conn;
}
?>