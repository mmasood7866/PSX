<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../../config/database.php';
require_once '../../classes/SignalGenerator.php';
require_once '../../classes/DataProvider.php';

$database = new Database();
$db = $database->getConnection();

$symbol = $_GET['symbol'] ?? null;

if (!$symbol) {
    echo json_encode(['success' => false, 'message' => 'Symbol is required']);
    exit;
}

$stmt = $db->prepare("SELECT * FROM settings");
$stmt->execute();
$settingsData = $stmt->fetchAll(PDO::FETCH_ASSOC);

$settings = [];
foreach ($settingsData as $setting) {
    $settings[$setting['setting_key']] = floatval($setting['setting_value']);
}

$dailyPrices = DataProvider::getTimeframePrices($symbol, 'daily');
$weeklyPrices = DataProvider::getTimeframePrices($symbol, 'weekly');
$monthlyPrices = DataProvider::getTimeframePrices($symbol, 'monthly');

$dailyAnalysis = count($dailyPrices) >= 50 ? SignalGenerator::analyzeStock($dailyPrices, $settings) : null;
$weeklyAnalysis = count($weeklyPrices) >= 30 ? SignalGenerator::analyzeStock($weeklyPrices, $settings) : null;
$monthlyAnalysis = count($monthlyPrices) >= 20 ? SignalGenerator::analyzeStock($monthlyPrices, $settings) : null;

if (!$dailyAnalysis) {
    echo json_encode(['success' => false, 'message' => 'Insufficient data for analysis']);
    exit;
}

$analysis = $dailyAnalysis;
$analysis['symbol'] = $symbol;
$analysis['last_price'] = end($dailyPrices);
$analysis['timestamp'] = date('Y-m-d H:i:s');

$analysis['timeframes'] = [
    'daily' => $dailyAnalysis['renko']['latest'],
    'weekly' => $weeklyAnalysis ? $weeklyAnalysis['renko']['latest'] : null,
    'monthly' => $monthlyAnalysis ? $monthlyAnalysis['renko']['latest'] : null
];

$analysis['weekly_rsi'] = $weeklyAnalysis ? [
    'latest' => $weeklyAnalysis['rsi']['latest'],
    'status' => $weeklyAnalysis['rsi']['status'],
    'crossovers' => $weeklyAnalysis['rsi']['crossovers']
] : null;

$analysis['monthly_rsi'] = $monthlyAnalysis ? [
    'latest' => $monthlyAnalysis['rsi']['latest'],
    'status' => $monthlyAnalysis['rsi']['status'],
    'crossovers' => $monthlyAnalysis['rsi']['crossovers']
] : null;

if (!empty($analysis['signals'])) {
    try {
        foreach ($analysis['signals'] as $signal) {
            $stmt = $db->prepare("
                SELECT COUNT(*) as count FROM signal_history 
                WHERE symbol = :symbol 
                AND signal_type = :signal_type 
                AND DATE(signal_date) = CURRENT_DATE
            ");
            $stmt->execute([
                ':symbol' => $symbol,
                ':signal_type' => $signal['type']
            ]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['count'] == 0) {
                $stmt = $db->prepare("
                    INSERT INTO signal_history (symbol, signal_type, rsi_value, macd_value, price, notes)
                    VALUES (:symbol, :signal_type, :rsi_value, :macd_value, :price, :notes)
                ");
                $stmt->execute([
                    ':symbol' => $symbol,
                    ':signal_type' => $signal['type'],
                    ':rsi_value' => $analysis['rsi']['latest'],
                    ':macd_value' => $analysis['macd']['latest_histogram'],
                    ':price' => $analysis['last_price'],
                    ':notes' => $signal['reason']
                ]);
            }
        }
    } catch (PDOException $e) {
    }
}

echo json_encode(['success' => true, 'data' => $analysis]);
?>