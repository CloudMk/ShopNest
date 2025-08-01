<?php 
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    // Vérifie que l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non authentifié", 401);
    }

    $user_id = $_SESSION['user_id'];
    $conn = getDBConnection();

    // Récupérer les listes de courses de l'utilisateur
    $sql = "SELECT id, title, status, course_limit, due_date, created_at, updated_at 
            FROM shopping_lists 
            WHERE user_id = ? 
            ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Erreur préparation requête : " . $conn->error);
    }
    $stmt->bind_param("i", $user_id);
    if (!$stmt->execute()) {
        throw new Exception("Erreur exécution requête : " . $stmt->error);
    }
    $result = $stmt->get_result();

    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $row['total_tasks'] = 0;
        $row['completed_tasks'] = 0;
        $row['completion_percentage'] = 0;
        $courses[] = $row;
    }
    $stmt->close();

    // Pour chaque course, récupérer les tâches associées
    foreach ($courses as &$course) {
        $stmtTasks = $conn->prepare("
            SELECT id, product_name, quantity, unit, price_est, is_bought, bought_at
            FROM shopping_items
            WHERE list_id = ?
            ORDER BY id ASC
        ");
        if (!$stmtTasks) {
            throw new Exception("Erreur préparation requête tâches : " . $conn->error);
        }
        $stmtTasks->bind_param("i", $course['id']);
        if (!$stmtTasks->execute()) {
            throw new Exception("Erreur exécution requête tâches : " . $stmtTasks->error);
        }
        $resTasks = $stmtTasks->get_result();

        $tasks = [];
        $completed = 0;
        while ($task = $resTasks->fetch_assoc()) {
            if ((int)$task['is_bought'] === 1) {
                $completed++;
            }
            $tasks[] = $task;
        }
        $stmtTasks->close();

        $course['tasks'] = $tasks;
        $course['total_tasks'] = count($tasks);
        $course['completed_tasks'] = $completed;
        $course['completion_percentage'] = $course['total_tasks'] > 0 
            ? round(($completed / $course['total_tasks']) * 100) 
            : 0;
    }
    unset($course); // éviter référence involontaire

    echo json_encode(['success' => true, 'data' => $courses]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
