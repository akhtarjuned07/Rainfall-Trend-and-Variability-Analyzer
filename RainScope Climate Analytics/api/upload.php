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
        
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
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
    
    $csvData = cleanData($csvData);
    
    if (empty($csvData)) {
        echo json_encode(['success' => false, 'message' => 'No valid data found in CSV']);
        exit;
    }
    
    $insertCount = 0;
    $stmt = $conn->prepare("INSERT INTO rainfall_data (date, rainfall, location) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    foreach ($csvData as $data) {
        $date = $data['date'] ?? '';
        $rainfall = $data['rainfall'] ?? 0;
        $loc = $data['location'] ?? $location;
        
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            try {
                $date = date('Y-m-d', strtotime($date));
            } catch (Exception $e) {
                continue;
            }
        }
        
        $stmt->bind_param('sds', $date, $rainfall, $loc);
        
        if ($stmt->execute()) {
            $insertCount++;
        }
    }
    
    $stmt->close();
    unlink($filepath);
    
    echo json_encode([
        'success' => true,
        'message' => 'Data uploaded successfully',
        'rows_inserted' => $insertCount
    ]);
    
} catch (Exception $e) {
    if (file_exists($filepath)) {
        unlink($filepath);
    }
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
