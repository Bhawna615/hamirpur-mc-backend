<?php
// Allow requests from any origin (for development)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";   // db connection

$title = $_POST['title'] ?? '';
$notice_text = $_POST['notice_text'] ?? '';

if ($title == "" || $notice_text == "") {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO notice_board (title, notice_text) VALUES (?, ?)");
$stmt->bind_param("ss", $title, $notice_text);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Notice saved successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save"]);
}
?>
