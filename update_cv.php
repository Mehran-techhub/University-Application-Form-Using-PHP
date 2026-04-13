<?php
$id = $_POST['id'];
$newCv = $_FILES['cv']['name'];
$tmpCv = $_FILES['cv']['tmp_name'];

$conn = new mysqli("localhost", "root", "", "university_db");
$res = $conn->query("SELECT cv_filename FROM users WHERE id=$id");
$oldCv = $res->fetch_assoc()['cv_filename'];
$oldCvPath = "uploads/" . $oldCv;

if (file_exists($oldCvPath)) {
    unlink($oldCvPath);
}

move_uploaded_file($tmpCv, "uploads/" . $newCv);
$conn->query("UPDATE users SET cv_filename='$newCv' WHERE id=$id");

echo "CV updated successfully.";
?>
