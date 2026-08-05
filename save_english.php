<?php
// This ensures PHP finds the folder regardless of where the script is called from
$data_folder = __DIR__ . '/data/';

// Create the folder if it's missing
if (!is_dir($data_folder)) {
    mkdir($data_folder, 0775, true);
}

$timestamp = date('Y-m-d_H-i-s');
$file_path = $data_folder . "english-profiles_{$timestamp}.json";

$json_data = file_get_contents('php://input');

if ($json_data && json_decode($json_data) !== null) {
    if (file_put_contents($file_path, $json_data)) {
        echo json_encode(["status" => "success", "message" => "Version $timestamp saved."]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Check folder permissions on /data/"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON data."]);
}
?>