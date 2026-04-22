<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$state = sanitizeInput($input['state'] ?? '');
$district = sanitizeInput($input['district'] ?? '');

if (!$state || !$district) {
    echo json_encode(['success' => false, 'message' => 'State and district required']);
    exit;
}

try {
    $query = "SELECT month_data, annual_rainfall FROM district_rainfall 
              WHERE state = ? AND district = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $state, $district);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'District not found']);
        exit;
    }
    
    $monthData = json_decode($row['month_data'], true);
    $annual = $row['annual_rainfall'];
    
    // Define seasons
    $seasons = [
        'Winter (Dec-Feb)' => ['dec', 'jan', 'feb'],
        'Pre-Monsoon (Mar-May)' => ['mar', 'apr', 'may'],
        'Monsoon (Jun-Sep)' => ['jun', 'jul', 'aug', 'sep'],
        'Post-Monsoon (Oct-Nov)' => ['oct', 'nov']
    ];
    
    $seasonalData = [];
    
    foreach ($seasons as $seasonName => $months) {
        $seasonalSum = 0;
        $monthCount = 0;
        $monthBreakdown = [];
        
        foreach ($months as $month) {
            $value = $monthData[strtolower($month)] ?? 0;
            $seasonalSum += $value;
            $monthCount++;
            $monthBreakdown[strtoupper($month)] = $value;
        }
        
        $seasonalAvg = $monthCount > 0 ? $seasonalSum / $monthCount : 0;
        $seasonalPercent = ($annual > 0) ? ($seasonalSum / $annual) * 100 : 0;
        
        $seasonalData[] = [
            'name' => $seasonName,
            'total' => round($seasonalSum, 2),
            'average_monthly' => round($seasonalAvg, 2),
            'percentage' => round($seasonalPercent, 1),
            'monthly_breakdown' => $monthBreakdown
        ];
    }
    
    $stmt->close();
    
    // Generate insights
    $insights = [];
    usort($seasonalData, function($a, $b) { return $b['total'] <=> $a['total']; });
    
    $insights[] = "Wettest season: " . $seasonalData[0]['name'] . " with " . $seasonalData[0]['total'] . " mm (" . $seasonalData[0]['percentage'] . "% of annual)";
    $insights[] = "Driest season: " . end($seasonalData)['name'] . " with " . end($seasonalData)['total'] . " mm";
    $insights[] = "Annual rainfall: " . $annual . " mm";
    
    // Find wettest month
    $monthNames = ['JAN'=>1,'FEB'=>2,'MAR'=>3,'APR'=>4,'MAY'=>5,'JUN'=>6,'JUL'=>7,'AUG'=>8,'SEP'=>9,'OCT'=>10,'NOV'=>11,'DEC'=>12];
    $maxMonth = array_key_first($monthData);
    $maxValue = 0;
    foreach ($monthData as $month => $value) {
        if ($value > $maxValue) {
            $maxValue = $value;
            $maxMonth = $month;
        }
    }
    $insights[] = "Wettest month: " . strtoupper($maxMonth) . " with " . round($maxValue, 2) . " mm";
    
    echo json_encode([
        'success' => true,
        'state' => $state,
        'district' => $district,
        'annual_rainfall' => (float)$annual,
        'seasonal_data' => $seasonalData,
        'monthly_data' => $monthData,
        'insights' => $insights
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
