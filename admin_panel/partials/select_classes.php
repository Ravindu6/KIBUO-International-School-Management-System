<?php
// Include your database connection file
include('config.php');

// Fetch unique class names from the classes table
$query = "SELECT DISTINCT class_name FROM classes ORDER BY class_name";
$result = mysqli_query($conn, $query);

// Check if the query was successful and if there are rows returned
if ($result && mysqli_num_rows($result) > 0) {
    // Loop through each row and generate the <option> elements
    while ($row = mysqli_fetch_assoc($result)) {
        // Escape the class name to prevent XSS attacks
        $class_name = htmlspecialchars($row['class_name']);
        echo "<option value='$class_name'>$class_name</option>";
    }
} else {
    // If no classes are found, display a default option
    echo '<option value="">No classes available</option>';
}

// Close the database connection
mysqli_close($conn);
?>