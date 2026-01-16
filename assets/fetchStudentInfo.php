<?php

include('config.php');

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $data = array('id' => $id);

    $sql = "SELECT students.*, student_guardian.*
            FROM students
            INNER JOIN student_guardian ON students.id = student_guardian.id  
            WHERE students.id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data["fname"] = $row["fname"];
            $data["lname"] = $row["lname"];
            $data["full_name"] = $row["full_name"]; // Full Name
            $data["initial_name"] = $row["initial_name"]; // Initial Name

            
            $data["class"] = $row["class"];
            $data["section"] = $row["section"];
            $data["gender"] = $row["gender"];
            $data["image"] = $row["image"];

            $dobString = $row["dob"];
            $timestamp = strtotime($dobString);
            $data["dob"] = date('Y-m-d', $timestamp);

            $data["phone"] = $row["phone"];
            $data["email"] = $row["email"];
            $data["address"] = $row["address"];
            $data["city"] = $row["city"];
            $data["zip"] = $row["zip"];
            $data["state"] = $row["state"];

            $data["guardian"] = $row["gname"];
            $data["gphone"] = $row["gphone"];
            $data["gaddress"] = $row["gaddress"];
            $data["gcity"] = $row["gcity"];
            $data["gzip"] = $row["gzip"];
            $data["relation"] = $row["relation"];


            $admissionDateString = $row["admission_date"];
            $timestamp = strtotime( $admissionDateString);
            $data["admission_date"] = date('Y-m-d', $timestamp);

            // New fields
            $data["admission_no"] = $row["admission_no"] ?? ""; // Admission Number
            $data["birth_certificate"] = $row["birth_certificate"] ?? "";
            $data["admission_document"] = $row["admission_document"] ?? "";
        }
    }

    $jsonData = json_encode($data);
    header('Content-Type: application/json');
    echo $jsonData;

    mysqli_stmt_close($stmt);
}

?>
