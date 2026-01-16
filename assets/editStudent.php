<?php

include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $fullName = $fname . " " . $lname; // Full Name
    $initialName = strtoupper(substr($fname, 0, 1)) . ". " . strtoupper(substr($lname, 0, 1)) . "."; // Initial Name

    $class = $_POST["class"];
    $section = $_POST["section"];
    $gender = $_POST["gender"];
    $dobString = $_POST["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp);

    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $zip = $_POST["zip"];
    $province = $_POST["province"];
    $guardian = $_POST["guardian"];
    $gphone = $_POST["gphone"];
    $gaddress = $_POST["gaddress"];
    $gcity = $_POST["gcity"];
    $gzip = $_POST["gzip"];
    $relation = $_POST["relation"];

    $allowedExtensions = ['png', 'jpeg', 'jpg', 'pdf'];
    $uploadDone = true;

    // Get existing details from database
    $sql = "SELECT admission_no, admission_date, birth_certificate, admission_document FROM students WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    $admissionNo = $row['admission_no']; // Keep the existing admission number
    $admissionDate = $row['admission_date']; // Keep the existing admission date
    $birthCertName = $row['birth_certificate'];
    $admissionDocName = $row['admission_document'];

    // Handle Birth Certificate Upload
    if (isset($_FILES["birth_certificate"]) && $_FILES["birth_certificate"]["error"] == 0) {
        $birthCertName = uploadFile($_FILES["birth_certificate"], $id);
    }

    // Handle Admission Document Upload
    if (isset($_FILES["admission_document"]) && $_FILES["admission_document"]["error"] == 0) {
        $admissionDocName = uploadFile($_FILES["admission_document"], $id);
    }

    $query = "UPDATE `students` 
              SET `fname`=?, `lname`=?, `full_name`=?, `initial_name`=?, `class`=?, `section`=?, `gender`=?, `dob`=?, 
                  `phone`=?, `email`=?, `address`=?, `city`=?, `zip`=?, `province`=?, `admission_no`=?, `admission_date`=?, 
                  `birth_certificate`=?, `admission_document`=? 
              WHERE `id`=?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssssssssssssss", 
    $id, $admission_no, $admission_date, 
    $fname, $lname, $full_name, $initial_name, 
    $gender, $class, $section, $dob, $image, 
    $birth_certificate, $admission_document, 
    $phone, $email, $address, $city, $zip, $province
);
    $query2 = "UPDATE student_guardian SET gname=?, gphone=?, gaddress=?, gcity=?, gzip=?, relation=? WHERE id=?";
    $stmt2 = mysqli_prepare($conn, $query2);
    mysqli_stmt_bind_param($stmt2, "sssssss", $guardian, $gphone, $gaddress, $gcity, $gzip, $relation, $id);
    
    $query3 = "UPDATE users SET email=? WHERE id=?";
    $stmt3 = mysqli_prepare($conn, $query3);
    mysqli_stmt_bind_param($stmt3, "ss", $email, $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_execute($stmt2) && mysqli_stmt_execute($stmt3)) {
        echo 'success';
    } else {
        echo "Something went wrong! Database error.";
    }

    mysqli_stmt_close($stmt);
    mysqli_stmt_close($stmt2);
    mysqli_stmt_close($stmt3);

} else {
    echo "Invalid request!";
}

// File Upload Function
function uploadFile($file, $id) {
    $allowedExtensions = ['png', 'jpeg', 'jpg', 'pdf'];
    $fileInfo = pathinfo($file["name"]);
    $fileExtension = strtolower($fileInfo['extension']);

    if (in_array($fileExtension, $allowedExtensions)) {
        $newName = $id . "_" . time() . "." . $fileExtension;
        $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $newName;

        if (move_uploaded_file($file["tmp_name"], $folder)) {
            return $newName;
        }
    }
    return "";
}

?>
