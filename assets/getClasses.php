<?php
// Include your database connection file (adjust path as necessary)
include('db_connection.php');

header('Content-Type: application/json');

// Initialize the response array
$response = array();

// Check if connection is established
if ($conn) {
    // SQL query to fetch class data
    $query = "SELECT * FROM classes";  // Adjust table and fields as per your database
    $result = $conn->query($query);

    // Check if there are rows returned
    if ($result->num_rows > 0) {
        // Fetch all class data as an associative array
        $classes = array();
        while ($row = $result->fetch_assoc()) {
            $classes[] = $row;
        }

        // Set the response status to success
        $response['status'] = 'success';
        $response['data'] = $classes;
    } else {
        // No classes found
        $response['status'] = 'error';
        $response['message'] = 'No classes found';
    }
} else {
    // Database connection failed
    $response['status'] = 'error';
    $response['message'] = 'Database connection failed';
}

// Close the database connection
$conn->close();

// Return the response as JSON
echo json_encode($response);

?>
