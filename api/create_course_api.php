<?php
session_start();
require_once '../includes/config.php'; // doit contenir getDBConnection()

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée", 405);
    }

    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Utilisateur non authentifié", 401);
    }

    $conn = getDBConnection();
    $user_id = $_SESSION['user_id'];

    // Récupérer et valider les champs
    $title = trim($_POST['title'] ?? '');
    $course_limit = isset($_POST['course_limit']) && $_POST['course_limit'] !== '' ? intval($_POST['course_limit']) : null;
    $due_date = trim($_POST['due_date'] ?? '');

    if ($due_date !== '') {
        $now = new DateTime();
        $due = new DateTime($due_date);
        if ($due < $now) {
            throw new Exception("La date limite ne peut pas être dans le passé.");
        }
    } else {
        $due_date = null;
    }

    $task_names = $_POST['task_name'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $units = $_POST['unit'] ?? [];
    $price_ests = $_POST['price_est'] ?? [];

    if ($title === '' || empty($task_names) || empty($quantities)) {
        throw new Exception("Veuillez remplir tous les champs requis.");
    }

    foreach ($task_names as $index => $name) {
        if (trim($name) === '' || !isset($quantities[$index]) || floatval($quantities[$index]) <= 0) {
            throw new Exception("Nom ou quantité invalide pour une des tâches.");
        }
    }

    // Démarrer transaction
    $conn->begin_transaction();

    // Insertion dans shopping_lists
    $stmt = $conn->prepare("INSERT INTO shopping_lists (user_id, title, course_limit, due_date, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
    if (!$stmt) {
        throw new Exception("Erreur préparation requête : " . $conn->error);
    }

    $stmt->bind_param("isis", $user_id, $title, $course_limit, $due_date);
    if (!$stmt->execute()) {
        throw new Exception("Erreur insertion cours : " . $stmt->error);
    }
    $list_id = $stmt->insert_id;
    $stmt->close();

    // Préparation insertion tâches
    $stmtTask = $conn->prepare("INSERT INTO shopping_items (list_id, product_name, quantity, unit, price_est, is_bought, created_at) VALUES (?, ?, ?, ?, ?, 0, NOW())");
    if (!$stmtTask) {
        throw new Exception("Erreur préparation requête tâche : " . $conn->error);
    }

    for ($i = 0; $i < count($task_names); $i++) {
        $task_name = trim($task_names[$i]);
        $quantity = floatval($quantities[$i]);
        $unit = isset($units[$i]) ? trim($units[$i]) : '';
        $price_est = isset($price_ests[$i]) && is_numeric($price_ests[$i]) ? floatval($price_ests[$i]) : null;

        // Pour price_est NULL, bind_param attend string, donc on remplace par null ou 0
        if ($price_est === null) {
            $price_est = null;
        }

        // En mysqli, pour passer NULL on doit utiliser bind_param avec 'd' mais pour null il faut utiliser 's' et gérer ça
        // Ici on force string et convertit null en NULL SQL via bind_param avec type 's' + gestion spécial
        // Solution simple : on utilise un placeholder et on gère NULL via une requête préparée en mode mysqli avec paramètres.

        // MAIS bind_param ne supporte pas NULL directement => on peut utiliser bindValue si PDO, sinon passer 0

        // Pour simplifier, on remplace NULL par 0.00
        $price_est = $price_est === null ? 0.00 : $price_est;

        $stmtTask->bind_param("isdss", $list_id, $task_name, $quantity, $unit, $price_est);

        if (!$stmtTask->execute()) {
            throw new Exception("Erreur insertion tâche : " . $stmtTask->error);
        }
    }

    $stmtTask->close();

    $conn->commit();

    echo json_encode(['success' => true, 'message' => 'Cours créé avec succès !']);
} catch (Exception $e) {
    if (isset($conn) && $conn->in_transaction) {
        $conn->rollback();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
