<?php
$conn = new mysqli("localhost", "root", "", "university_db");
$campus_id = $_GET['campus_id'];
$res = $conn->query("SELECT * FROM departments WHERE campus_id=$campus_id");
echo "<option value=''>Choose Department</option>";
while ($row = $res->fetch_assoc()) {
    echo "<option value='{$row['id']}'>{$row['name']}</option>";
}
?>
