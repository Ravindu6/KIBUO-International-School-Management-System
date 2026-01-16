<?php
// Include your database connection
include('config.php');

// Fetch all classes
$sql = "SELECT id, class_name, section, teacher FROM classes";
$result = $conn->query($sql);

$classes = [];

if ($result->num_rows > 0) {
    // Output each class
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    
    // Return the classes as JSON
    echo json_encode($classes);
} else {
    // No classes found
    echo json_encode([]);
}

// Close the database connection
$conn->close();
?>
