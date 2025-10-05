<?php
$servername ="localhost";
$username = "root";
$password ="";
$database ="job_protals";

$conn = new mysqli($servername, $username,$password,$database);

if($conn->connect_error){
    die("Connection failde:". $conn->connect_error);
}
?>