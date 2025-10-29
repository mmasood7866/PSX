<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$limit = $_GET['limit'] ?? 50;
$symbol = $_GET['symbol'] ?? null;

$query = "SELECT * FROM signal_history";
$params = [];

if ($symbol) {
    $query .= " WHERE symbol = :symbol";
    $params[':symbol'] = $symbol;
}

$query .= " ORDER BY signal_date DESC LIMIT :limit";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
$stmt->execute();

$signals = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success' => true, 'data' => $signals]);
?>