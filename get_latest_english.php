<?php
// Look for files matching the pattern
$files = glob(__DIR__ . '/data/english-profiles_*.json');

// Also include the original file as a fallback if no timestamped ones exist
if (file_exists(__DIR__ . '/data/english-profiles.json')) {
    $files[] = __DIR__ . '/data/english-profiles.json';
}

if ($files) {
    // Sort by modified time, newest first
    usort($files, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });
    
    header('Content-Type: application/json');
    echo file_get_contents($files[0]);
} else {
    http_response_code(404);
    echo json_encode(["error" => "No profile files found."]);
}
?>