<?php 
session_start();
ini_set('display_errors', 0); // ❌ Ne pas afficher les erreurs en HTML
ini_set('log_errors', 1);     // ✅ Les enregistrer dans les logs
error_reporting(E_ALL);

header('Content-Type: application/json');

// 🔄 Connexion à la base de données
require_once '../includes/config.php';

// 🔒 Vérification que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access. Please log in."]);
    exit;
}

// 📦 Récupération des données JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['title']) || empty(trim($data['title']))) {
    http_response_code(400);
    echo json_encode(["error" => "The title field is required."]);
    exit;
}

$title = trim($data['title']);
$user_id = $_SESSION['user_id'];

try {
    $pdo = getDBConnection(); // Connexion sécurisée à MySQL (via db_connect.php)

    $stmt = $pdo->prepare("INSERT INTO shopping_lists (user_id, title) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $title);
    $stmt->execute();

    echo json_encode([
        "success" => true,
        "message" => "Shopping list created successfully.",
        "list_id" => $stmt->insert_id,
        "title" => $title
    ]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Server error: " . $e->getMessage()]);
    exit;
}
?>
