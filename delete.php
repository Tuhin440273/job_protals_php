<?php
include "db.php"; // database connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM applicants WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Record deleted successfully!";
        header("Location: view.php"); // ডিলিটের পরে view.php তে রিডাইরেক্ট করবে
        exit;
    } else {
        echo "❌ Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID Found!";
}
$conn->close();
?>
