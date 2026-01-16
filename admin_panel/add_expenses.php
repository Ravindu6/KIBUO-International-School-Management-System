<?php
include('config.php'); // Include database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data
    $expense_type = $_POST['expense_type'];
    $voucher_no = $_POST['voucher_no'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $expense_date = $_POST['expense_date'];

    // Prepare SQL query to insert data into the expense table
    $query = "INSERT INTO expense (expense_type, voucher_no, description, amount, expense_date)
              VALUES ('$expense_type', '$voucher_no', '$description', '$amount', '$expense_date')";

    // Check if the query was successful
    if (mysqli_query($conn, $query)) {
        // Success message (can be customized)
        echo "<script>alert('Expense added successfully!'); window.location.href='expenses.php';</script>";
    } else {
        // If there's an error, display the error message
        echo "<script>alert('There was an error submitting the form: " . mysqli_error($conn) . "');</script>";
    }
}
?>

