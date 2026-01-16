<?php
include("config.php");
$response = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $uniqueId = "S" . time();
    $admissionNo = $_POST["admission_no"]; // Current date as admission date
    // Generate a unique admission number

    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $fullName = $_POST["full_name"]; // Concatenate full name
    $initialName = $_POST["initial_name"]; // Extract initials

    $admissionDateString = $_POST["admission_date"];
    $timestamp = strtotime($admissionDateString);
    $admissionDate = date('d-m-Y', $timestamp);

    $dobString = $_POST["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp);

    $gender = $_POST["gender"];
    $class = $_POST["class"];
    $section = $_POST["section"];
    $imageName = "default.png";
    $birthCertName = "";
    $admissionDocName = "";

    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $zip = $_POST["zip"];
    $state = $_POST["state"];
    $guardian = $_POST["guardian"];
    $gphone = $_POST["gphone"];
    $gaddress = $_POST["gaddress"];
    $gcity = $_POST["gcity"];
    $gzip = $_POST["gzip"];
    $relation = $_POST["relation"];

    $uploadDone = true;
    $invalidFormat = false;

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo 'Email already exists!';
    } else {

        // Handle student photo upload
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $imageName = uploadFile($_FILES["image"], $uniqueId);
        }

        // Handle birth certificate upload
        if (isset($_FILES["birth_certificate"]) && $_FILES["birth_certificate"]["error"] == 0) {
            $birthCertName = uploadFile($_FILES["birth_certificate"], $uniqueId);
        }

        // Handle admission document upload
        if (isset($_FILES["admission_document"]) && $_FILES["admission_document"]["error"] == 0) {
            $admissionDocName = uploadFile($_FILES["admission_document"], $uniqueId);
        }

        if (!$invalidFormat) {
            // Insert into students table with new fields
            $addStudentDetailQuery = "INSERT INTO `students` 
            (`s_no`, `id`, `admission_no`, `admission_date`, `fname`, `lname`, `full_name`, `initial_name`, `gender`, `class`, `section`, `dob`, `image`, `birth_certificate`, `admission_document`, `phone`, `email`, `address`, `city`, `zip`, `state`) 
            VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $addStudentDetailQuery);
        
        if (!$stmt) {
            die("Statement preparation failed: " . mysqli_error($conn));
        }
        
            mysqli_stmt_bind_param($stmt, "ssssssssssssssssssss", 
                $uniqueId, $admissionNo, $admissionDate, $fname, $lname, $fullName, $initialName, $gender, $class, $section, $dob, 
                $imageName, $birthCertName, $admissionDocName, $phone, $email, $address, $city, $zip, $state);
            mysqli_stmt_execute($stmt);

            // Insert into student_guardian table
            $addGuardianDetailQuery = "INSERT INTO `student_guardian` (`s_no`, `id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`) 
                VALUES (NULL, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $addGuardianDetailQuery);
            mysqli_stmt_bind_param($stmt, "sssssss", $uniqueId, $guardian, $gphone, $gaddress, $gcity, $gzip, $relation);
            mysqli_stmt_execute($stmt);

            // Create hashed password using DOB
            $password = str_replace("-", "", $dob);
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Insert into users table
            $addUserDetailQuery = "INSERT INTO `users` (`s_no`, `id`, `email`, `password_hash`, `role`, `theme`) 
                VALUES (NULL, ?, ?, ?, 'student', 'light')";

            $stmt = mysqli_prepare($conn, $addUserDetailQuery);
            mysqli_stmt_bind_param($stmt, "sss", $uniqueId, $email, $passwordHash);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $response = 'success';

                if (!$uploadDone) {
                    $response = "Image upload failed! (Student successfully added)";
                }
            } else {
                $response = 'Error - Unable to add student';
            }
        }
    }
} else {
    $response  = "Invalid request!";
}

echo $response;

// File Upload Function
function uploadFile($file, $uniqueId) {
    $allowedExtensions = ['png', 'jpeg', 'jpg', 'pdf'];
    $fileInfo = pathinfo($file["name"]);
    $fileExtension = strtolower($fileInfo['extension']);

    if (in_array($fileExtension, $allowedExtensions)) {
        $newName = $uniqueId . time() . "." . $fileExtension;
        $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $newName;

        if (move_uploaded_file($file["tmp_name"], $folder)) {
            return $newName;
        }
    }
    return "";
}
?>
