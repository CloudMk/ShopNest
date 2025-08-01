<?php
session_start();
require_once '../includes/config.php';  // Doit définir getDBConnection()

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée", 405);
    }

    // Vérification des champs requis
    $required = ['task_id', 'product_name', 'quantity', 'unit', 'price_est'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Champ manquant : $field", 400);
        }
    }

    // Récupération sécurisée des données
    $task_id = intval($_POST['task_id']);
    $product_name = trim($_POST['product_name']);
    $quantity = intval($_POST['quantity']);
    $unit = trim($_POST['unit']);
    $price_est = floatval($_POST['price_est']);

    $conn = getDBConnection();
    if (!$conn) {
        throw new Exception("Connexion base de données invalide", 500);
    }

    // Prépare la requête
    $stmt = $conn->prepare("UPDATE shopping_items SET product_name = ?, quantity = ?, unit = ?, price_est = ? WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Erreur préparation requête: " . $conn->error, 500);
    }

    $stmt->bind_param("sidsi", $product_name, $quantity, $unit, $price_est, $task_id);

    if (!$stmt->execute()) {
        throw new Exception("Échec de la mise à jour : " . $stmt->error, 500);
    }

    $stmt->close();
    $conn->close();

    echo json_encode(['success' => true, 'message' => 'Tâche modifiée avec succès']);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
