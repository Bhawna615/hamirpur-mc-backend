<?php
// Allow cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// DB connection
$host = "localhost:3307";
$user = "root";
$pass = "";
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit();
}

// Handle OPTIONS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Use null coalescing to avoid undefined keys
$branch = isset($data["branch"]) ? $data["branch"] : "";
$designation = isset($data["designation"]) ? $data["designation"] : "";
$name = isset($data["name"]) ? $data["name"] : "";
$office_no = isset($data["office_no"]) ? $data["office_no"] : "";
$epbax_no = isset($data["epbax_no"]) ? $data["epbax_no"] : "";
$mobile_no = isset($data["mobile_no"]) ? $data["mobile_no"] : "";

// Validate required fields
if (empty($branch) || empty($designation) || empty($name)) {
    echo json_encode(["status" => "error", "message" => "Required fields missing"]);
    exit();
}

// Insert Query
$sql = "INSERT INTO contacts (branch, designation, name, office_no, epbax_no, mobile_no, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit();
}

$stmt->bind_param("ssssss", $branch, $designation, $name, $office_no, $epbax_no, $mobile_no);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Contact saved successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Execute failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
