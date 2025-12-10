<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Database connection
$host = "localhost:3307";
$user = "root";       // your DB username
$pass = "";           // your DB password
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo json_encode(["error" => $conn->connect_error]);
    exit;
}

// Fetch Office Orders documents
// Only fetch documents where branch = 'Office Orders'
// Construct the URL assuming documents are stored in MC_Hamirpur folder
$sql = "SELECT id, document AS name, CONCAT('http://localhost/MC_Hamirpur/uploads/', document) AS url, created_at 
        FROM `act&rules` 
        WHERE branch = 'Office Orders' 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

$orders = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
} else {
    echo json_encode(["error" => $conn->error]);
    exit;
}

echo json_encode($orders);
$conn->close();
?>
