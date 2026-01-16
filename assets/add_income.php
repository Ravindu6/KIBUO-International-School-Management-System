<?php 
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $income_type = $_POST['income_type'];
    $voucher_no = $_POST['voucher_no'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $income_date = $_POST['income_date'];

    $query = "INSERT INTO financial_types (type, code, description, created_at) VALUES ('income', ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $income_type, $description, $income_date);
    
    if ($stmt->execute()) {
        echo "<script>alert('Income added successfully!'); window.location.href='income.php';</script>";
    } else {
        echo "<script>alert('Error adding income.'); window.location.href='income.php';</script>";
    }
}
?>
