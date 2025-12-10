<?php
header("Content-Type: application/json");
include "db.php";

$id = $_POST['id'] ?? '';

if ($id == "") {
    echo json_encode(["status" => "error", "message" => "ID required"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM notice_board WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Notice deleted"]);
} else {
    echo json_encode(["status" => "error", "message" => "Deletion failed"]);
}
?>
