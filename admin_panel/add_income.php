<?php
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $income_type = $_POST['income_type'];
    $voucher_no = $_POST['voucher_no'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $income_date = $_POST['income_date'];

    // Validate inputs
    if (empty($voucher_no) || empty($amount) || empty($income_date)) {
        echo "<script>alert('Please fill all required fields!'); window.history.back();</script>";
        exit();
    }

    // Insert data into database
    $stmt = $conn->prepare("INSERT INTO income (income_type, voucher_no, description, amount, income_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssds", $income_type, $voucher_no, $description, $amount, $income_date);

    if ($stmt->execute()) {
        echo "<script>alert('Income added successfully!'); window.location.href='income.php';</script>";
    } else {
        echo "<script>alert('Error adding income!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
