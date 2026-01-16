<?php
include('config/db_connect.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "DELETE FROM classes WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: class.php?success=Class Deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
