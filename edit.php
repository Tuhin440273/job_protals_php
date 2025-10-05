<?php
include "db.php";

// যদি ফর্ম সাবমিট হয়
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $ssc_exam = $_POST['ssc_exam'];
    $ssc_board = $_POST['ssc_board'];
    $ssc_result = $_POST['ssc_result'];
    $ssc_year = $_POST['ssc_year'];
    $hsc_exam = $_POST['hsc_exam'];
    $hsc_board = $_POST['hsc_board'];
    $hsc_result = $_POST['hsc_result'];
    $hsc_year = $_POST['hsc_year'];

    $sql = "UPDATE applicants 
            SET name='$name', father_name='$father_name',
                ssc_exam='$ssc_exam', ssc_board='$ssc_board', ssc_result='$ssc_result', ssc_year='$ssc_year',
                hsc_exam='$hsc_exam', hsc_board='$hsc_board', hsc_result='$hsc_result', hsc_year='$hsc_year'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Record updated successfully!";
        header("Location: view.php"); 
        exit;
    } else {
        echo "❌ Error updating record: " . $conn->error;
    }
}

// প্রথমে ডাটা ফেচ করে দেখাবে
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM applicants WHERE id=$id");
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Applicant</title>
</head>
<body>
    <h2>Edit Application</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
        Father Name: <input type="text" name="father_name" value="<?php echo $row['father_name']; ?>"><br><br>

        <h3>SSC Info</h3>
        Exam: <input type="text" name="ssc_exam" value="<?php echo $row['ssc_exam']; ?>"><br>
        Board: <input type="text" name="ssc_board" value="<?php echo $row['ssc_board']; ?>"><br>
        Result: <input type="text" name="ssc_result" value="<?php echo $row['ssc_result']; ?>"><br>
        Year: <input type="text" name="ssc_year" value="<?php echo $row['ssc_year']; ?>"><br><br>

        <h3>HSC Info</h3>
        Exam: <input type="text" name="hsc_exam" value="<?php echo $row['hsc_exam']; ?>"><br>
        Board: <input type="text" name="hsc_board" value="<?php echo $row['hsc_board']; ?>"><br>
        Result: <input type="text" name="hsc_result" value="<?php echo $row['hsc_result']; ?>"><br>
        Year: <input type="text" name="hsc_year" value="<?php echo $row['hsc_year']; ?>"><br><br>

        <input type="submit" name="update" value="Update">
    </form>
</body>
</html>
