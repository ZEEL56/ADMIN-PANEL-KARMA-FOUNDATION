<?php
// API endpoint for fetching news
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = get_db();
    $stmt = $pdo->query("SELECT * FROM news WHERE status='published' ORDER BY publish_date DESC");
    $news = $stmt->fetchAll();
    
    // Add full image URLs
    foreach ($news as &$item) {
        if ($item['cover_image']) {
            $item['cover_image'] = 'https://' . $_SERVER['HTTP_HOST'] . '/uploads/' . $item['cover_image'];
        }
    }
    
    echo json_encode(['success' => true, 'data' => $news]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
