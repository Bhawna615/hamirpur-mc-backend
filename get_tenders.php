<?php
// ---------- CORS Headers ----------
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ---------- Database Connection ----------
$host = "localhost:3307";
$user = "root";
$password = "";
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// ---------- Handle File Upload ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Debug: check if file is received
    if (!isset($_FILES['file'])) {
        echo "Error: No file received";
        exit;
    }

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo "Error uploading file: " . $_FILES['file']['error'];
        exit;
    }

    $tenderBranch = isset($_POST['branch']) ? $_POST['branch'] : 'Unknown';

    $uploadDir = "uploads/tenders/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // create directory if not exists
    }

    // Clean filename to prevent issues
    $fileName = basename($_FILES['file']['name']);
    $fileName = preg_replace("/[^a-zA-Z0-9_\.-]/", "_", $fileName);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        // Ensure $fileName is not empty before DB insert
        if (empty($fileName)) {
            echo "Error: File name is empty";
            exit;
        }

        // Insert record into database
        $stmt = $conn->prepare("INSERT INTO tenders (file, branch, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $fileName, $tenderBranch);

        if ($stmt->execute()) {
            echo "Tender uploaded successfully";
        } else {
            echo "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error moving uploaded file";
    }

    $conn->close();
    exit;
}

// ---------- Fetch Tenders (GET Request) ----------
$query = "SELECT * FROM tenders ORDER BY id DESC";
$result = $conn->query($query);

$tenders = [];
while ($row = $result->fetch_assoc()) {
    $tenders[] = $row;
}

echo json_encode($tenders);

$conn->close();
?>
