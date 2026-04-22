<?php
require '../includes/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['file'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$file = $_FILES['file'];
$location = sanitizeInput($_POST['location'] ?? '');

if (!$location) {
    echo json_encode(['success' => false, 'message' => 'Location is required']);
    exit;
}

if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'File upload error']);
    exit;
}

if (!validateCSV($file['name'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid file format. Please upload a CSV file']);
    exit;
}

$filename = uniqid() . '_' . basename($file['name']);
$uploadDir = '../uploads/';
$filepath = $uploadDir . $filename;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $filepath)) {
    echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file']);
    exit;
}

try {
    $csvData = [];
    
    if (($handle = fopen($filepath, 'r')) !== false) {
        $header = null;
        $row_num = 0;
        
        while (($row = fgetcsv($handle, 2000, ',')) !== false) {
            $row_num++;
            
            if ($header === null) {
                $header = array_map('strtolower', $row);
                continue;
            }
            
            $dataRow = [];
            foreach ($header as $index => $col) {
                $dataRow[$col] = trim($row[$index] ?? '');
            }
            $csvData[] = $dataRow;
        }
        fclose($handle);
    }
    
    if (empty($csvData)) {
        echo json_encode(['success' => false, 'message' => 'No valid data found in CSV']);
        exit;
    }
    
    // Check if this is district data (has DISTRICT column) or time-series data
    $firstRow = $csvData[0];
    $isDistrictData = isset($firstRow['district']) && isset($firstRow['state_ut_name']);
    
    if ($isDistrictData) {
        // Process district rainfall data
        $insertCount = insertDistrictData($csvData, $location, $conn);
    } else {
        // Process time-series data (original format)
        $csvData = cleanData($csvData);
        $insertCount = insertTimeSeriesData($csvData, $conn);
    }
    
    unlink($filepath);
    
    echo json_encode([
        'success' => true,
        'message' => 'Data uploaded successfully',
        'rows_inserted' => $insertCount,
        'data_type' => $isDistrictData ? 'district' : 'timeseries'
    ]);
    
} catch (Exception $e) {
    if (file_exists($filepath)) {
        unlink($filepath);
    }
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}

function insertDistrictData($data, $location, $conn) {
    $count = 0;
    
    // Create table for district data if not exists
    $createTable = "CREATE TABLE IF NOT EXISTS district_rainfall (
        id INT AUTO_INCREMENT PRIMARY KEY,
        state VARCHAR(100),
        district VARCHAR(100),
        month_data JSON,
        annual_rainfall DECIMAL(10,2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_district (state, district)
    )";
    
    $conn->query($createTable);
    
    $stmt = $conn->prepare("INSERT INTO district_rainfall (state, district, month_data, annual_rainfall) 
                           VALUES (?, ?, ?, ?) 
                           ON DUPLICATE KEY UPDATE month_data=VALUES(month_data), annual_rainfall=VALUES(annual_rainfall)");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    foreach ($data as $row) {
        $state = trim($row['state_ut_name'] ?? '');
        $district = trim($row['district'] ?? '');
        $annual = (float)($row['annual'] ?? 0);
        
        // Build monthly data JSON
        $months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];
        $monthData = [];
        
        foreach ($months as $month) {
            $monthData[$month] = (float)($row[$month] ?? 0);
        }
        
        $monthJson = json_encode($monthData);
        
        $stmt->bind_param('sssd', $state, $district, $monthJson, $annual);
        
        if ($stmt->execute()) {
            $count++;
        }
    }
    
    $stmt->close();
    return $count;
}

function insertTimeSeriesData($data, $conn) {
    $count = 0;
    $stmt = $conn->prepare("INSERT INTO rainfall_data (date, rainfall, location) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    foreach ($data as $row) {
        $date = $row['date'] ?? '';
        $rainfall = $row['rainfall'] ?? 0;
        $location = $row['location'] ?? 'Unknown';
        
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            try {
                $date = date('Y-m-d', strtotime($date));
            } catch (Exception $e) {
                continue;
            }
        }
        
        $stmt->bind_param('sds', $date, $rainfall, $location);
        
        if ($stmt->execute()) {
            $count++;
        }
    }
    
    $stmt->close();
    return $count;
}
?>
