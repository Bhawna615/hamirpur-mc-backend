<?php
// Allow cross-origin requests (for development)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";

$id = $_POST['id'] ?? '';
$title = $_POST['title'] ?? '';
$notice_text = $_POST['notice_text'] ?? '';

if (!$id || !$title || !$notice_text) {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit;
}

$stmt = $conn->prepare("UPDATE notice_board SET title=?, notice_text=? WHERE id=?");
$stmt->bind_param("ssi", $title, $notice_text, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Notice updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update"]);
}
?>
