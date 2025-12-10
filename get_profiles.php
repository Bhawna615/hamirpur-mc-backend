<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json");

$conn = new mysqli("localhost:3307", "root", "", "mc_hamirpur");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Connection Failed"]);
    exit();
}

// Fetch only latest profile for each post (Mayor, Commissioner)
$sql = "
    SELECT p1.id, p1.name, p1.post, p1.image 
    FROM profiles p1
    INNER JOIN (
        SELECT post, MAX(id) AS latest_id
        FROM profiles
        GROUP BY post
    ) p2
    ON p1.id = p2.latest_id
    ORDER BY p1.post ASC
";

$result = $conn->query($sql);

$profiles = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $profiles[] = $row;
    }
}

echo json_encode($profiles);
exit();
?>
