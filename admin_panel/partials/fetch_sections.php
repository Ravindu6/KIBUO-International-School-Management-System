<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "_sms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['class_name'])) {
    $class_name = $conn->real_escape_string($_POST['class_name']);
    
    $sections = $conn->query("SELECT DISTINCT section FROM classes WHERE class_name = '$class_name' ORDER BY section ASC");
    
    while ($row = $sections->fetch_assoc()) {
        echo "<option value='".$row['section']."'>".$row['section']."</option>";
    }
}
?>
