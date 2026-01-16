<?php
include('config.php'); // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type']; // 'income' or 'expense'
    $code = $_POST['code'];
    $description = $_POST['description'];

    if (empty($code) || empty($description)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    // Insert data into financial_types table
    $stmt = $conn->prepare("INSERT INTO financial_types (type, code, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $type, $code, $description);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Record added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error adding record"]);
    }

    $stmt->close();
    $conn->close();
}
?>
