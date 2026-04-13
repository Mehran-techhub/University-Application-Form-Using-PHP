<?php
$conn = new mysqli("localhost", "root", "", "university_db");
$dept_id = $_GET['dept_id'];
$res = $conn->query("SELECT * FROM posts WHERE department_id=$dept_id");
echo "<option value=''>Choose Post</option>";
while ($row = $res->fetch_assoc()) {
    echo "<option value='{$row['id']}'>{$row['name']}</option>";
}
?>
