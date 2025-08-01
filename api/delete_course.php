<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non connecté", 401);
    }

    $user_id = $_SESSION['user_id'];
    $conn = getDBConnection();

    // Lecture de l'ID de la course dans l'URL
    $course_id = $_GET['id'] ?? null;
    if (!$course_id || !is_numeric($course_id)) {
        throw new Exception("ID de course invalide", 400);
    }

    // Vérifie si ce course appartient bien à l'utilisateur connecté
    $stmt = $conn->prepare("SELECT id FROM shopping_lists WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $course_id, $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        throw new Exception("Course non trouvée ou accès refusé", 403);
    }
    $stmt->close();

    // Supprimer les tâches associées
    $stmtTasks = $conn->prepare("DELETE FROM shopping_items WHERE list_id = ?");
    $stmtTasks->bind_param("i", $course_id);
    $stmtTasks->execute();
    $stmtTasks->close();

    // Supprimer la course
    $stmtDelete = $conn->prepare("DELETE FROM shopping_lists WHERE id = ?");
    $stmtDelete->bind_param("i", $course_id);
    $stmtDelete->execute();
    $stmtDelete->close();

    echo json_encode(['success' => true, 'message' => 'Course supprimée avec succès.']);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
