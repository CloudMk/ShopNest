<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non authentifié", 401);
    }

    $user_id = $_SESSION['user_id'];
    $conn = getDBConnection();

    $task_id = $_GET['id'] ?? null;
    if (!$task_id || !is_numeric($task_id)) {
        throw new Exception("ID de tâche invalide");
    }

    // Vérifie que la tâche appartient bien à une liste de l'utilisateur
    $stmt = $conn->prepare("
        SELECT si.id FROM shopping_items si
        INNER JOIN shopping_lists sl ON si.list_id = sl.id
        WHERE si.id = ? AND sl.user_id = ?
    ");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Tâche non trouvée ou accès refusé");
    }
    $stmt->close();

    // Supprimer la tâche
    $stmtDelete = $conn->prepare("DELETE FROM shopping_items WHERE id = ?");
    $stmtDelete->bind_param("i", $task_id);
    $stmtDelete->execute();
    $stmtDelete->close();

    echo json_encode(['success' => true, 'message' => 'Tâche supprimée avec succès.']);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
