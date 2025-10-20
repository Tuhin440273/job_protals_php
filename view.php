<?php
include "db.php";

// Search
$search = '';
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
}

// SQL Query
$sql = "SELECT * FROM applications";
if ($search != '') {
    $sql .= " WHERE 
        applicant_name LIKE '%$search%' OR
        father_name LIKE '%$search%' OR
        mother_name LIKE '%$search%' OR
        dob LIKE '%$search%' OR
        religion LIKE '%$search%' OR
        gender LIKE '%$search%' OR
        mobile LIKE '%$search%' OR
        email LIKE '%$search%' OR
        present_address LIKE '%$search%' OR
        permanent_address LIKE '%$search%' OR
        ssc_exam LIKE '%$search%' OR
        ssc_board LIKE '%$search%' OR
        ssc_result LIKE '%$search%' OR
        ssc_year LIKE '%$search%' OR
        hsc_exam LIKE '%$search%' OR
        hsc_board LIKE '%$search%' OR
        hsc_result LIKE '%$search%' OR
        hsc_year LIKE '%$search%'";
}
$sql .= " ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Applicants List</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        table { width:100%; margin:20px auto; border-collapse:collapse; background:white; box-shadow:0 0 8px rgba(0,0,0,0.08); }
        th, td { padding:8px; border:1px solid #ddd; text-align:left; font-size:14px; }
        th { background:#017143; color:white; }
        a { color:#017143; text-decoration:none; font-weight:600; }
        .center { text-align:center; }
        .search { text-align:center; margin-bottom:15px; }
        input[type=text] { padding:6px; width:200px; border-radius:5px; border:1px solid #ccc; }
        input[type=submit] { padding:6px 12px; background:#017143; color:white; border:none; border-radius:5px; cursor:pointer; }
        .back { display:block; width:150px; margin:10px auto; text-align:center; padding:8px; background:#017143; color:#fff; border-radius:6px; text-decoration:none; }
    </style>
</head>
<body>
    <h2 style="text-align:center; color:#017143;">Applicants List</h2>

    <div class="search">
        <form method="get">
            <input type="text" name="search" placeholder="Search any column..." value="<?= htmlspecialchars($search) ?>">
            <input type="submit" value="Search">
        </form>
    </div>

    <table>
        <tr>
            <th>SL No</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>SSC Result</th>
            <th>Father</th>
            <th>Mother</th>
            <th>SSC Exam</th>
            <th>SSC Board</th>
            <th>SSC Year</th>
            <th>HSC Exam</th>
            <th>HSC Board</th>
            <th>HSC Result</th>
            <th>HSC Year</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Religion</th>
            <th>Present Address</th>
            <th>Permanent Address</th>
            <th>Email</th>
        </tr>

        <?php
        $sl = 1;
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $id = (int)$row['id'];
                $search_param = $search != '' ? "&search=" . urlencode($search) : '';
                echo "<tr>
                        <td><a href='details.php?id={$id}{$search_param}'>".$sl++."</a></td>
                        <td><a href='details.php?id={$id}{$search_param}'>".htmlspecialchars($row['applicant_name'])."</a></td>
                        <td>".$row['mobile']."</td>
                        <td>".$row['ssc_result']."</td>
                        <td>".htmlspecialchars($row['father_name'])."</td>
                        <td>".htmlspecialchars($row['mother_name'])."</td>
                        <td>".$row['ssc_exam']."</td>
                        <td>".$row['ssc_board']."</td>
                        <td>".$row['ssc_year']."</td>
                        <td>".$row['hsc_exam']."</td>
                        <td>".$row['hsc_board']."</td>
                        <td>".$row['hsc_result']."</td>
                        <td>".$row['hsc_year']."</td>
                        <td>".$row['dob']."</td>
                        <td>".$row['gender']."</td>
                        <td>".$row['religion']."</td>
                        <td>".htmlspecialchars($row['present_address'])."</td>
                        <td>".htmlspecialchars($row['permanent_address'])."</td>
                        <td>".htmlspecialchars($row['email'])."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='19' class='center'>No records found</td></tr>";
        }
        ?>
    </table>

    <a class="back" href="index.php">➕ New Application</a>
</body>
</html>
<?php $conn->close(); ?>
