<?php
// Include your database connection
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the posted data
    $classId = $_POST['id'];
    $className = $_POST['className'];
    $classSection = $_POST['classSection'];
    $classTeacher = $_POST['classTeacher'];

    // Prepare SQL to update the class
    $sql = "UPDATE classes SET class_name = ?, section = ?, teacher = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sssi", $className, $classSection, $classTeacher, $classId);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            echo "success"; // Return success message
        } else {
            echo "Error: Unable to edit class.";
        }
        
        $stmt->close();
    } else {
        echo "Error: Unable to prepare statement.";
    }
    
    // Close the database connection
    $conn->close();
}
?>
