<?php
// Database Connection
$servername = "localhost";
$username   = "root";   // আপনার MySQL username
$password   = "";       // আপনার MySQL password (xampp এ সাধারণত ফাঁকা থাকে)
$dbname     = "job_portal";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Data
$sql = "SELECT * FROM applications ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Applicants List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f6f9;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #017143;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: center;
    }
    th {
      background: #017143;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>

<h2>Applicants List</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Applicant Name</th>
    <th>Father's Name</th>
    <th>Mother's Name</th>
    <th>DOB</th>
    <th>Religion</th>
    <th>Gender</th>
    <th>Mobile</th>
    <th>Email</th>
    <th>Present Address</th>
    <th>Permanent Address</th>
    <th>SSC Exam</th>
    <th>SSC Board</th>
    <th>SSC Result</th>
    <th>SSC Year</th>
    <th>HSC Exam</th>
    <th>HSC Board</th>
    <th>HSC Result</th>
    <th>HSC Year</th>
    <th>Applied At</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>".$row['id']."</td>
                  <td>".$row['applicant_name']."</td>
                  <td>".$row['father_name']."</td>
                  <td>".$row['mother_name']."</td>
                  <td>".$row['dob']."</td>
                  <td>".$row['religion']."</td>
                  <td>".$row['gender']."</td>
                  <td>".$row['mobile']."</td>
                  <td>".$row['email']."</td>
                  <td>".$row['present_address']."</td>
                  <td>".$row['permanent_address']."</td>
                  <td>".$row['ssc_exam']."</td>
                  <td>".$row['ssc_board']."</td>
                  <td>".$row['ssc_result']."</td>
                  <td>".$row['ssc_year']."</td>
                  <td>".$row['hsc_exam']."</td>
                  <td>".$row['hsc_board']."</td>
                  <td>".$row['hsc_result']."</td>
                  <td>".$row['hsc_year']."</td>
                  <td>".$row['created_at']."</td>
                </tr>";
      }
  } else {
      echo "<tr><td colspan='20' style='color:red;'>No Applications Found</td></tr>";
  }
  ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
