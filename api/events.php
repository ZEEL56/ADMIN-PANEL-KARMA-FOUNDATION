<?php
// API endpoint for fetching events
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = get_db();
    $stmt = $pdo->query("SELECT * FROM events WHERE status='upcoming' ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
    
    // Add full image URLs
    foreach ($events as &$event) {
        if ($event['banner']) {
            $event['banner'] = 'https://' . $_SERVER['HTTP_HOST'] . '/uploads/' . $event['banner'];
        }
    }
    
    echo json_encode(['success' => true, 'data' => $events]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
