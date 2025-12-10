<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Database connection
$host = "localhost:3307";
$user = "root";       
$pass = "";           
$db   = "MC_Hamirpur"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

// Check if title is set
if (!isset($_POST['title']) || empty(trim($_POST['title']))) {
    echo json_encode(['status' => 'error', 'message' => 'Title is required']);
    exit;
}

// Check if content is set
if (!isset($_POST['content']) || empty(trim($_POST['content']))) {
    echo json_encode(['status' => 'error', 'message' => 'Content is required']);
    exit;
}

$title = $conn->real_escape_string($_POST['title']);
$content = $conn->real_escape_string($_POST['content']);

// Insert into database (title + content)
$sql = "INSERT INTO flash_news (title, content) VALUES ('$title', '$content')";
if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Flash News uploaded successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database insert failed: ' . $conn->error]);
}

$conn->close();
?>
