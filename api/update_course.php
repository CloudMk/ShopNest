<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non authentifié", 401);
    }

    $user_id = $_SESSION['user_id'];

    // Lire le corps de la requête JSON
    $data = json_decode(file_get_contents('php://input'), true);

    $course_id = $data['id'] ?? null;
    $title = trim($data['title'] ?? '');
    $course_limit = intval($data['course_limit'] ?? 0);
    $due_date = $data['due_date'] ?? null;

    // Validation
    if (!$course_id || !is_numeric($course_id)) {
        throw new Exception("ID de la course invalide.");
    }
    if (empty($title)) {
        throw new Exception("Le titre est requis.");
    }
    if ($course_limit <= 0) {
        throw new Exception("La limite doit être supérieure à 0.");
    }
    if (!$due_date) {
        throw new Exception("La date limite est requise.");
    }

    $conn = getDBConnection();

    // Vérifier que la course appartient à l'utilisateur
    $stmtCheck = $conn->prepare("SELECT id FROM shopping_lists WHERE id = ? AND user_id = ?");
    $stmtCheck->bind_param("ii", $course_id, $user_id);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();
    if ($result->num_rows === 0) {
        throw new Exception("Course non trouvée ou accès refusé.");
    }
    $stmtCheck->close();

    // Mise à jour
    $stmtUpdate = $conn->prepare("UPDATE shopping_lists SET title = ?, course_limit = ?, due_date = ? WHERE id = ?");
    $stmtUpdate->bind_param("sisi", $title, $course_limit, $due_date, $course_id);
    if (!$stmtUpdate->execute()) {
        throw new Exception("Erreur lors de la mise à jour : " . $stmtUpdate->error);
    }

    echo json_encode(['success' => true, 'message' => 'Course mise à jour avec succès.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
