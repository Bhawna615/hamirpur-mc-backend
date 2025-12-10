<?php
header("Access-Control-Allow-Origin: *"); // allow requests from any origin
header("Content-Type: application/json");

// Database connection
$host = "localhost:3307";
$user = "root";       
$pass = "";           
$db   = "MC_Hamirpur"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Fetch flash news
$sql = "SELECT id, title, content, created_at FROM flash_news ORDER BY created_at DESC";
$result = $conn->query($sql);

$news = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $news[] = $row;
    }
}

echo json_encode($news);

$conn->close();
?>
