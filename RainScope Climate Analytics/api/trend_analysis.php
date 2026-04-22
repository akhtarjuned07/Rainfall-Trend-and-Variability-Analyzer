<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$location = sanitizeInput($input['location'] ?? '');
$start_year = (int)($input['start_year'] ?? date('Y') - 10);
$end_year = (int)($input['end_year'] ?? date('Y'));

if (!$location) {
    echo json_encode(['success' => false, 'message' => 'Location is required']);
    exit;
}

try {
    $query = "SELECT date, rainfall FROM rainfall_data 
              WHERE location = ? 
              AND YEAR(date) BETWEEN ? AND ?
              ORDER BY date ASC";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param('sii', $location, $start_year, $end_year);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();
    
    if (empty($data)) {
        echo json_encode(['success' => false, 'message' => 'No data found for the selected criteria']);
        exit;
    }
    
    $dates = [];
    $rainfall = [];
    
    foreach ($data as $row) {
        $dates[] = $row['date'];
        $rainfall[] = (float)$row['rainfall'];
    }
    
    $trendAnalysis = calculateTrendAnalysis($rainfall);
    $movingAvg = calculateMovingAverage($rainfall);
    
    $insights = generateInsights($trendAnalysis, [], $end_year - $start_year);
    
    echo json_encode([
        'success' => true,
        'data' => [
            'dates' => $dates,
            'rainfall' => $rainfall,
            'trend' => $movingAvg
        ],
        'insights' => $insights,
        'analysis' => $trendAnalysis
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
