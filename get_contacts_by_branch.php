<?php
// Enable errors for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Allow CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Exit on preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

// ------------------ DB Connection ------------------
$host = "localhost:3307"; // adjust if needed
$user = "root";
$password = "";
$dbname = "MC_Hamirpur"; // make sure this database exists

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: ".$conn->connect_error]));
}

// Get the branch/designation from GET
$designation = isset($_GET['branch']) ? $_GET['branch'] : "";

// Prepare and execute query
$sql = "SELECT * FROM contacts WHERE designation = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $designation);
$stmt->execute();
$result = $stmt->get_result();

// Fetch results
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

// Return JSON
echo json_encode($contacts);

// Close connection
$conn->close();
?>
