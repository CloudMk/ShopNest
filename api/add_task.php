<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non connecté", 401);
    }

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        throw new Exception("Aucune donnée reçue", 400);
    }

    $list_id = $data['list_id'] ?? null;
    $product_name = trim($data['product_name'] ?? '');
    $quantity = intval($data['quantity'] ?? 1);
    $unit = trim($data['unit'] ?? '');
    $price_est = floatval($data['price_est'] ?? 0);

    if (!$list_id || empty($product_name)) {
        throw new Exception("Données manquantes ou invalides", 400);
    }

    $conn = getDBConnection();

    // Vérifier que la liste appartient à l'utilisateur
    $stmtCheck = $conn->prepare("SELECT id FROM shopping_lists WHERE id = ? AND user_id = ?");
    $stmtCheck->bind_param("ii", $list_id, $_SESSION['user_id']);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Liste introuvable ou accès refusé", 403);
    }
    $stmtCheck->close();

    // Insertion de la tâche
    $stmt = $conn->prepare("INSERT INTO shopping_items (list_id, product_name, quantity, unit, price_est) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isisd", $list_id, $product_name, $quantity, $unit, $price_est);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['success' => true, 'message' => 'Tâche ajoutée avec succès.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
