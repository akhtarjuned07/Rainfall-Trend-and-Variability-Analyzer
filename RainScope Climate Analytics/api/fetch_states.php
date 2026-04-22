<?php
require '../includes/db.php';

header('Content-Type: application/json');

try {
    $query = "SELECT DISTINCT state FROM district_rainfall ORDER BY state ASC";
    $result = $conn->query($query);
    
    $states = [];
    while ($row = $result->fetch_assoc()) {
        $states[] = $row['state'];
    }
    
    echo json_encode([
        'success' => true,
        'states' => $states,
        'count' => count($states)
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
