<?php
// Étape 1 : Créer la base de données 'shopnest' si elle n'existe pas
$host = 'localhost';
$user = 'root';
$password = '';
$dbName = 'shopnest';

// Connexion sans base pour créer la base
$conn = new mysqli($host, $user, $password);
if ($conn->connect_error) {
    die("❌ Connexion échouée : " . $conn->connect_error);
}

$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sqlCreateDB) === TRUE) {
    echo "✅ Base de données '$dbName' créée ou déjà existante.<br><br>";
} else {
    die("❌ Erreur création de la base : " . $conn->error);
}
$conn->close();

// Étape 2 : Connexion avec la fonction getDBConnection()
require_once '../includes/config.php';
$conn = getDBConnection();

// Étape 3 : Création des tables
$tables = [

    // 1. Utilisateurs
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        city VARCHAR(100),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )",

    // 2. Listes d’achats (cours)
    "CREATE TABLE IF NOT EXISTS shopping_lists (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        course_limit INT DEFAULT NULL,
        status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
        due_date DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )",

    // 3. Éléments de liste (items ou tâches)
    "CREATE TABLE IF NOT EXISTS shopping_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        list_id INT NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        quantity DECIMAL(8,2) DEFAULT 1,
        unit VARCHAR(20) DEFAULT 'task',
        price_est DECIMAL(10,2) DEFAULT NULL,
        is_bought TINYINT(1) DEFAULT 0,
        bought_at DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (list_id) REFERENCES shopping_lists(id) ON DELETE CASCADE
    )",

    // 4. Catégories
    "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE
    )",

    // 5. Sessions utilisateur
    "CREATE TABLE IF NOT EXISTS sessions (
        id VARCHAR(128) PRIMARY KEY,
        user_id INT NOT NULL,
        expires_at DATETIME NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )"
];

// Étape 4 : Exécuter les requêtes
foreach ($tables as $index => $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "✅ Table " . ($index + 1) . " créée avec succès.<br>";
    } else {
        echo "❌ Erreur table " . ($index + 1) . " : " . $conn->error . "<br>";
    }
}

$conn->close();
?>
