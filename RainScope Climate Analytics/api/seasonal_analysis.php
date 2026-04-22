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
$year = (int)($input['year'] ?? date('Y'));

if (!$location) {
    echo json_encode(['success' => false, 'message' => 'Location is required']);
    exit;
}

try {
    $query = "SELECT date, rainfall FROM rainfall_data 
              WHERE location = ? 
              AND YEAR(date) = ?
              ORDER BY date ASC";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param('si', $location, $year);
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
    
    $seasonalStats = calculateSeasonalStats($data);
    
    $seasonalData = [
        'Winter' => $seasonalStats['Winter']['mean'],
        'Pre-monsoon' => $seasonalStats['Pre-monsoon']['mean'],
        'Monsoon' => $seasonalStats['Monsoon']['mean'],
        'Post-monsoon' => $seasonalStats['Post-monsoon']['mean']
    ];
    
    $insights = generateInsights(
        ['direction' => 'stable', 'slope' => 0],
        $seasonalStats,
        1
    );
    
    echo json_encode([
        'success' => true,
        'data' => $seasonalData,
        'stats' => $seasonalStats,
        'insights' => $insights
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
