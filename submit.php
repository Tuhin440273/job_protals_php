<?php
// Database Connection
$servername = "localhost"; 
$username   = "root";   
$password   = "";       
$dbname     = "job_app";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data safely
$applicant_name   = $_POST['applicant_name'];
$father_name      = $_POST['father_name'];
$mother_name      = $_POST['mother_name'];
$dob              = $_POST['dob'];
$religion         = $_POST['religion'];
$gender           = $_POST['gender'];
$mobile           = $_POST['mobile'];
$email            = $_POST['email'];
$present_address  = $_POST['present_address'];
$permanent_address= $_POST['permanent_address'];
$ssc_exam         = $_POST['ssc_exam'];
$ssc_board        = $_POST['ssc_board'];
$ssc_result       = $_POST['ssc_result'];
$ssc_year         = $_POST['ssc_year'];
$hsc_exam         = $_POST['hsc_exam'];
$hsc_board        = $_POST['hsc_board'];
$hsc_result       = $_POST['hsc_result'];
$hsc_year         = $_POST['hsc_year'];

// Insert Query (without nationality)
$sql = "INSERT INTO applications 
(applicant_name, father_name, mother_name, dob, religion, gender, mobile, email, 
present_address, permanent_address, ssc_exam, ssc_board, ssc_result, ssc_year, 
hsc_exam, hsc_board, hsc_result, hsc_year) 
VALUES 
('$applicant_name', '$father_name', '$mother_name', '$dob', '$religion', '$gender', '$mobile', '$email',
'$present_address', '$permanent_address', '$ssc_exam', '$ssc_board', '$ssc_result', '$ssc_year',
'$hsc_exam', '$hsc_board', '$hsc_result', '$hsc_year')";

if ($conn->query($sql) === TRUE) {
    // Redirect to view.php after success
    header("Location: view.php");
    exit();
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
