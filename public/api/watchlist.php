<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $db->prepare("SELECT * FROM watchlist ORDER BY symbol");
    $stmt->execute();
    $watchlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $watchlist]);
}

elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['symbol']) && isset($data['name'])) {
        try {
            $stmt = $db->prepare("INSERT INTO watchlist (symbol, name) VALUES (:symbol, :name)");
            $stmt->bindParam(':symbol', $data['symbol']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Stock added to watchlist']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Stock already in watchlist']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    }
}

elseif ($method === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['id'])) {
        $stmt = $db->prepare("DELETE FROM watchlist WHERE id = :id");
        $stmt->bindParam(':id', $data['id']);
        $stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Stock removed from watchlist']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing stock ID']);
    }
}
?>