<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non authentifié", 401);
    }

    // Récupération JSON POST body
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, true);

    if (!isset($input['task_id'])) {
        throw new Exception("ID de tâche manquant.");
    }

    $task_id = intval($input['task_id']);
    $is_bought = (isset($input['is_bought']) && $input['is_bought'] == 1) ? 1 : 0;

    if ($task_id <= 0) {
        throw new Exception("ID de tâche invalide.");
    }

    $conn = getDBConnection();

    // Vérifie que la tâche appartient à un cours de l'utilisateur
    $sql = "SELECT si.id, si.list_id
            FROM shopping_items si
            JOIN shopping_lists sl ON si.list_id = sl.id
            WHERE si.id = ? AND sl.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $task_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        throw new Exception("Tâche non trouvée ou non autorisée.");
    }
    $row = $result->fetch_assoc();
    $list_id = $row['list_id'];
    $stmt->close();

    // Mise à jour de is_bought et bought_at
    $sql = "UPDATE shopping_items
            SET is_bought = ?, bought_at = IF(? = 1, NOW(), NULL)
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $is_bought, $is_bought, $task_id);
    if (!$stmt->execute()) {
        throw new Exception("Erreur mise à jour : " . $stmt->error);
    }
    $stmt->close();

    // Calcul du nombre de tâches complétées / total
    $sql = "SELECT 
                COUNT(*) AS total, 
                SUM(is_bought = 1) AS completed 
            FROM shopping_items 
            WHERE list_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $list_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $progress = $result->fetch_assoc();
    $stmt->close();

    $total = $progress['total'] ?? 0;
    $completed = $progress['completed'] ?? 0;
    $percent = $total > 0 ? round(($completed / $total) * 100) : 0;

    echo json_encode([
        'success' => true,
        'message' => 'Statut de la tâche mis à jour',
        'progress' => [
            'completed' => $completed,
            'total' => $total,
            'percent' => $percent,
            'label' => "$completed/$total tâches complétées ($percent%)"
        ]
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
