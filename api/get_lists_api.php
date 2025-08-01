<?php
// 🇫🇷 API: retourne les listes de l'utilisateur connecté, avec filtres, recherche et pagination.

session_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header('Cache-Control: no-store');

require_once '../includes/config.php'; // getDBConnection()

// ✅ Méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Method not allowed. Use GET.']);
    exit;
}

// ✅ Auth
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized access. Please log in.']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// ✅ Paramètres (status, q, page, per_page)
$status = isset($_GET['status']) ? strtolower(trim($_GET['status'])) : 'all';
$allowed_status = ['active', 'completed', 'cancelled', 'all'];
if (!in_array($status, $allowed_status, true)) {
    $status = 'all';
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$per_page = isset($_GET['per_page']) ? (int) $_GET['per_page'] : 10;
if ($per_page < 1)  $per_page = 10;
if ($per_page > 50) $per_page = 50;

$offset = ($page - 1) * $per_page;

// ✅ Construction dynamique du WHERE
$conditions = ['user_id = ?'];
$types = 'i';
$params = [$user_id];

if ($status !== 'all') {
    $conditions[] = 'status = ?';
    $types .= 's';
    $params[] = $status;
}
if ($q !== '') {
    $conditions[] = 'title LIKE ?';
    $types .= 's';
    $params[] = '%' . $q . '%';
}

$where = implode(' AND ', $conditions);

$mysqli = getDBConnection();

// ✅ Compter le total
$count_sql = "SELECT COUNT(*) AS total FROM shopping_lists WHERE $where";
$count_stmt = $mysqli->prepare($count_sql);
if (!$count_stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error (prepare count).']);
    exit;
}
$count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$count_res = $count_stmt->get_result();
$row_total = $count_res->fetch_assoc();
$total = (int) ($row_total['total'] ?? 0);
$count_stmt->close();

// ✅ Récupération des données
$list_sql = "SELECT id, title, status, created_at, updated_at
             FROM shopping_lists
             WHERE $where
             ORDER BY created_at DESC
             LIMIT ? OFFSET ?";
$list_stmt = $mysqli->prepare($list_sql);
if (!$list_stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error (prepare list).']);
    exit;
}

$types_select = $types . 'ii';
$params_select = array_merge($params, [$per_page, $offset]);
$list_stmt->bind_param($types_select, ...$params_select);
$list_stmt->execute();

$res = $list_stmt->get_result();
$lists = [];
while ($r = $res->fetch_assoc()) {
    $lists[] = [
        'id'         => (int) $r['id'],
        'title'      => $r['title'],
        'status'     => $r['status'],
        'created_at' => $r['created_at'],
        'updated_at' => $r['updated_at'],
    ];
}
$list_stmt->close();

echo json_encode([
    'success' => true,
    'data'    => $lists,
    'meta'    => [
        'page'        => $page,
        'per_page'    => $per_page,
        'total'       => $total,
        'total_pages' => max(1, (int) ceil($total / $per_page)),
        'filters'     => [
            'status' => $status,
            'q'      => $q
        ]
    ]
]);
exit;
?>