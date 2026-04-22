<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

$state = sanitizeInput($_GET['state'] ?? '');

if (!$state) {
    echo json_encode(['success' => false, 'message' => 'State parameter required']);
    exit;
}

try {
    $query = "SELECT district, annual_rainfall FROM district_rainfall 
              WHERE state = ? 
              ORDER BY district ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $state);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $districts = [];
    
    while ($row = $result->fetch_assoc()) {
        $districts[] = [
            'name' => $row['district'],
            'annual_rainfall' => (float)$row['annual_rainfall']
        ];
    }
    
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'state' => $state,
        'districts' => $districts,
        'count' => count($districts)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
