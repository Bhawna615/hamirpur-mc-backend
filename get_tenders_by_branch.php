<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Database connection
$host = "localhost:3307";
$user = "root";
$password = "";
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Map numeric IDs to branch names
$branchMap = [
    100 => "Project Cell",
    101 => "Road and Building",
    102 => "Estate Branch",
    103 => "Health Department",
    104 => "Account Branch",
    105 => "Shimla Jal Prabandhan Nigam",
    106 => "Miscellaneous",
];

// Get branch ID from query parameter
$branchId = isset($_GET['branch']) ? intval($_GET['branch']) : 0;

if (!isset($branchMap[$branchId])) {
    echo json_encode(["error" => "Invalid branch"]);
    exit;
}

$branchName = $branchMap[$branchId];

// Prepare and execute query
$stmt = $conn->prepare("SELECT id, tender_file AS file, created_at FROM tenders WHERE branch = ? ORDER BY created_at DESC");
$stmt->bind_param("s", $branchName);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$stmt->close();
$conn->close();
?>
