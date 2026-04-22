<?php

function calculateTrendAnalysis($data) {
    if (count($data) < 2) return null;
    
    $n = count($data);
    $sum_x = 0;
    $sum_y = 0;
    $sum_xy = 0;
    $sum_x2 = 0;
    
    foreach ($data as $index => $value) {
        $sum_x += $index;
        $sum_y += $value;
        $sum_xy += ($index * $value);
        $sum_x2 += ($index * $index);
    }
    
    $slope = ($n * $sum_xy - $sum_x * $sum_y) / ($n * $sum_x2 - $sum_x * $sum_x);
    $intercept = ($sum_y - $slope * $sum_x) / $n;
    
    $trendDirection = $slope > 0 ? 'increasing' : 'decreasing';
    
    return [
        'slope' => round($slope, 4),
        'direction' => $trendDirection,
        'intercept' => round($intercept, 4)
    ];
}

function calculateMovingAverage($data, $window = 12) {
    $result = [];
    $n = count($data);
    
    for ($i = 0; $i < $n; $i++) {
        $start = max(0, $i - floor($window / 2));
        $end = min($n - 1, $i + floor($window / 2));
        $sum = 0;
        $count = 0;
        
        for ($j = $start; $j <= $end; $j++) {
            $sum += $data[$j];
            $count++;
        }
        
        $result[$i] = round($sum / $count, 2);
    }
    
    return $result;
}

function getSeason($month) {
    $month = (int)$month;
    
    if ($month >= 12 || $month <= 2) return 'Winter';
    if ($month >= 3 && $month <= 5) return 'Pre-monsoon';
    if ($month >= 6 && $month <= 9) return 'Monsoon';
    if ($month >= 10 && $month <= 11) return 'Post-monsoon';
    
    return 'Unknown';
}

function calculateSeasonalStats($data) {
    $seasons = [
        'Winter' => [],
        'Pre-monsoon' => [],
        'Monsoon' => [],
        'Post-monsoon' => []
    ];
    
    foreach ($data as $item) {
        $month = (int)date('m', strtotime($item['date']));
        $season = getSeason($month);
        $seasons[$season][] = (float)$item['rainfall'];
    }
    
    $stats = [];
    foreach ($seasons as $seasonName => $values) {
        if (empty($values)) {
            $stats[$seasonName] = [
                'mean' => 0,
                'std_dev' => 0,
                'cv' => 0,
                'count' => 0
            ];
            continue;
        }
        
        $mean = array_sum($values) / count($values);
        $variance = 0;
        
        foreach ($values as $value) {
            $variance += pow($value - $mean, 2);
        }
        
        $variance /= count($values);
        $std_dev = sqrt($variance);
        $cv = $mean > 0 ? ($std_dev / $mean) * 100 : 0;
        
        $stats[$seasonName] = [
            'mean' => round($mean, 2),
            'std_dev' => round($std_dev, 2),
            'cv' => round($cv, 2),
            'count' => count($values)
        ];
    }
    
    return $stats;
}

function cleanData($data) {
    $cleaned = [];
    
    foreach ($data as $row) {
        $date = isset($row['date']) ? trim($row['date']) : '';
        $rainfall = isset($row['rainfall']) ? trim($row['rainfall']) : '';
        $location = isset($row['location']) ? trim($row['location']) : '';
        
        if (!empty($date) && !empty($rainfall) && is_numeric($rainfall) && $rainfall >= 0) {
            $cleaned[] = [
                'date' => $date,
                'rainfall' => (float)$rainfall,
                'location' => $location
            ];
        }
    }
    
    return $cleaned;
}

function generateInsights($trendData, $seasonalData, $years = 10) {
    $insights = [];
    
    if ($trendData['direction'] === 'increasing') {
        $insights[] = "Rainfall trend is " . $trendData['direction'] . " with slope of " . abs($trendData['slope']) . " mm/month";
    } else {
        $insights[] = "Rainfall trend is " . $trendData['direction'] . " with slope of " . abs($trendData['slope']) . " mm/month";
    }
    
    $monsoon = $seasonalData['Monsoon'] ?? null;
    if ($monsoon && $monsoon['mean'] > 0) {
        $insights[] = "Monsoon season average rainfall: " . $monsoon['mean'] . " mm (±" . $monsoon['std_dev'] . " mm)";
    }
    
    return $insights;
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function validateCSV($filename) {
    $allowed_types = ['text/csv', 'text/plain', 'application/vnd.ms-excel'];
    $file_type = mime_content_type($filename);
    
    if (!in_array($file_type, $allowed_types) && !preg_match('/\.csv$/i', $filename)) {
        return false;
    }
    
    return true;
}

function generateDistrictInsights($comparison, $state) {
    $insights = [];
    
    if (empty($comparison)) {
        return ['No data available for this state'];
    }
    
    // Find highest rainfall district
    $maxDistrict = $comparison[0];
    $insights[] = "🏔️ Highest rainfall: " . $maxDistrict['district'] . " with " . round($maxDistrict['annual'], 0) . " mm annually";
    
    // Find lowest rainfall district
    $minDistrict = end($comparison);
    $insights[] = "🏜️ Lowest rainfall: " . $minDistrict['district'] . " with " . round($minDistrict['annual'], 0) . " mm annually";
    
    // Calculate variation
    $min = $minDistrict['annual'];
    $max = $maxDistrict['annual'];
    if ($min > 0) {
        $variation = (($max - $min) / $min) * 100;
        $insights[] = "📊 Rainfall variation across districts: " . round($variation, 1) . "%";
    }
    
    // Calculate average
    $avg = array_reduce($comparison, function($sum, $item) {
        return $sum + $item['annual'];
    }, 0) / count($comparison);
    $insights[] = "📈 Average rainfall in " . $state . ": " . round($avg, 0) . " mm";
    
    // Count districts above and below average
    $above = array_filter($comparison, function($item) use ($avg) {
        return $item['annual'] > $avg;
    });
    $insights[] = "✓ " . count($above) . " out of " . count($comparison) . " districts are above average";
    
    return $insights;
}

?>
