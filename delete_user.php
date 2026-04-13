<?php
$id = $_GET['id'];
$conn = new mysqli("localhost", "root", "", "university_db");
$res = $conn->query("SELECT cv_filename FROM users WHERE id=$id");
$row = $res->fetch_assoc();
$cvFile = "uploads/" . $row['cv_filename'];

$conn->query("DELETE FROM users WHERE id=$id");
if (file_exists($cvFile)) {
    unlink($cvFile);
}
echo "User and CV deleted.";
?>
