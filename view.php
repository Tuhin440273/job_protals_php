<?php
include "db.php";
$sql = "SELECT * FROM applicants ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Applicants</title>
    <style>
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { border:1px solid #333; padding:8px; text-align:center; }
        th { background:#017143; color:white; }
        body { font-family:Arial; background:#f4f6f8; padding:20px; }
        a { text-decoration:none; padding:5px 10px; border-radius:5px; }
        .edit { background:#4CAF50; color:white; }
        .delete { background:#f44336; color:white; }
    </style>
</head>
<body>
    <h2>All Applicants</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Father</th>
            <th>Mother</th>
            <th>DOB</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>SSC Exam</th>
            <th>SSC Result</th>
            <th>HSC Exam</th>
            <th>HSC Result</th>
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
                        <td>".$row['mobile']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['ssc_exam']."</td>
                        <td>".$row['ssc_result']."</td>
                        <td>".$row['hsc_exam']."</td>
                        <td>".$row['hsc_result']."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No records found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>
