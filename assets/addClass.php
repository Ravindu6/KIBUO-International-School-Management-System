<?php
// Include your database connection
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the posted data
    $className = $_POST['className'];
    $classSection = $_POST['classSection'];
    $classTeacher = $_POST['classTeacher'];

    // Prepare SQL to insert the class into the database
    $sql = "INSERT INTO classes (class_name, section, teacher) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sss", $className, $classSection, $classTeacher);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            echo "success"; // Return success message
        } else {
            echo "Error: Unable to add class.";
        }
        
        $stmt->close();
    } else {
        echo "Error: Unable to prepare statement.";
    }
    
    // Close the database connection
    $conn->close();
}
?>
