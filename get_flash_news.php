<?php
// Allow requests from React app
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Existing code starts here
header('Content-Type: application/json');

// Database connection
$host = "localhost:3307";
$user = "root";        
$pass = "";            
$db   = "MC_Hamirpur"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

// Fetch all flash news
$sql = "SELECT id, title, content, created_at FROM flash_news ORDER BY created_at DESC";
$result = $conn->query($sql);

$flashNews = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $flashNews[] = $row;
    }
}

echo json_encode(['status' => 'success', 'data' => $flashNews]);

$conn->close();
?>
