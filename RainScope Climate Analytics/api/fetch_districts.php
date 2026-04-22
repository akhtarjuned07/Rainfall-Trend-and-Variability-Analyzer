<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

$query = "SELECT state, district, annual_rainfall, month_data FROM district_rainfall ORDER BY state, district";
$result = $conn->query($query);

if (!$result) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$districts = [];
$states = [];

while ($row = $result->fetch_assoc()) {
    $state = $row['state'];
    $district = $row['district'];
    
    if (!in_array($state, $states)) {
        $states[] = $state;
    }
    
    $monthData = json_decode($row['month_data'], true);
    
    $districts[] = [
        'state' => $state,
        'district' => $district,
        'annual' => (float)$row['annual_rainfall'],
        'months' => $monthData
    ];
}

echo json_encode([
    'success' => true,
    'districts' => $districts,
    'states' => $states,
    'count' => count($districts)
]);
?>
