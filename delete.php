<?php
include "db.php"; // database connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM applicants WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Record deleted successfully!";
        header("Location: view.php"); 
        exit;
    } else {
        echo "❌ Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID Found!";
}
$conn->close();
?>
