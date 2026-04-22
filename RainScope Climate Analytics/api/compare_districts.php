<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$state = sanitizeInput($input['state'] ?? '');
$districts = $input['districts'] ?? [];

if (!$state || empty($districts)) {
    echo json_encode(['success' => false, 'message' => 'State and districts required']);
    exit;
}

try {
    $placeholders = implode(',', array_fill(0, count($districts), '?'));
    $query = "SELECT state, district, annual_rainfall, month_data 
              FROM district_rainfall 
              WHERE state = ? AND district IN ($placeholders)
              ORDER BY annual_rainfall DESC";
    
    $stmt = $conn->prepare($query);
    $params = array_merge([$state], $districts);
    
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    $comparison = [];
    $months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
    $monthlyAverages = array_fill_keys(array_map('strtolower', $months), 0);
    
    while ($row = $result->fetch_assoc()) {
        $monthData = json_decode($row['month_data'], true);
        
        $comparison[] = [
            'district' => $row['district'],
            'annual' => (float)$row['annual_rainfall'],
            'months' => $monthData
        ];
        
        // Calculate averages
        foreach ($monthData as $month => $value) {
            $monthlyAverages[$month] += $value;
        }
    }
    
    $districtCount = count($comparison);
    if ($districtCount > 0) {
        foreach ($monthlyAverages as $month => $value) {
            $monthlyAverages[$month] = round($value / $districtCount, 2);
        }
    }
    
    $stmt->close();
    
    // Generate insights
    $insights = generateDistrictInsights($comparison, $state);
    
    echo json_encode([
        'success' => true,
        'state' => $state,
        'districts' => $comparison,
        'monthly_average' => $monthlyAverages,
        'insights' => $insights,
        'months' => $months
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

function generateDistrictInsights($comparison, $state) {
    $insights = [];
    
    if (empty($comparison)) {
        return ['No data available for this state'];
    }
    
    // Find highest rainfall district
    $maxDistrict = $comparison[0];
    $insights[] = "Highest rainfall: " . $maxDistrict['district'] . " with " . $maxDistrict['annual'] . " mm annually";
    
    // Find lowest rainfall district
    $minDistrict = end($comparison);
    $insights[] = "Lowest rainfall: " . $minDistrict['district'] . " with " . $minDistrict['annual'] . " mm annually";
    
    // Calculate variation
    $min = $minDistrict['annual'];
    $max = $maxDistrict['annual'];
    $variation = (($max - $min) / $min) * 100;
    $insights[] = "Rainfall variation across districts: " . round($variation, 1) . "%";
    
    // Find monsoon season
    $monsoonMonths = ['jun', 'jul', 'aug', 'sep'];
    $totalMonsoon = 0;
    foreach ($monsoonMonths as $month) {
        $totalMonsoon += $maxDistrict['months'][$month] ?? 0;
    }
    $insights[] = "Monsoon (Jun-Sep) rainfall in highest district: " . round($totalMonsoon, 2) . " mm";
    
    return $insights;
}
?>
