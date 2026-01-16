<?php
// Include the database connection file
include('config.php');

// Initialize variables
$class_name = isset($_POST['class_name']) ? $_POST['class_name'] : null;

// Prepare the query to fetch sections
if ($class_name) {
    // Fetch sections for the selected class
    $query = "SELECT DISTINCT section FROM classes WHERE class_name = ? ORDER BY section";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $class_name);
} else {
    // Fetch all sections if no class is selected
    $query = "SELECT DISTINCT section FROM classes ORDER BY section";
    $stmt = $conn->prepare($query);
}

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

// Generate the <option> elements
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<option value="' . htmlspecialchars($row['section']) . '">' . htmlspecialchars($row['section']) . '</option>';
    }
} else {
    echo '<option value="">No sections available</option>';
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>