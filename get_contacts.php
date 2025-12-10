<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Optional: handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// your existing code...

// DB Connection
$host = "localhost:3307"; // MySQL port
$user = "root";
$pass = "";
$db = "MC_Hamirpur";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Fetch contacts
$sql = "SELECT id, branch, designation, name, office_no, epbax_no, mobile_no, created_at
        FROM contacts
        ORDER BY created_at DESC";

$result = $conn->query($sql);
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
echo json_encode($contacts);
$conn->close();
?>
