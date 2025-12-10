<?php
// Database connection
$host = "localhost:3307";
$user = "root";
$password = "";
$db = "MC_Hamirpur";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all defaulter files
$sql = "SELECT id, file_name, file_path, uploaded_at FROM defaulter_files ORDER BY uploaded_at DESC";
$result = $conn->query($sql);

$files = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Generate a full URL for the file
        $row['url'] = "http://localhost/MC_Hamirpur/uploads_defaulters/" . $row['file_path'];
        $files[] = $row;
    }
}

// Return JSON
header('Content-Type: application/json');
echo json_encode($files);

$conn->close();
?>
