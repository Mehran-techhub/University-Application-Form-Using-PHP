<?php
$conn = new mysqli("localhost", "root", "", "university_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $campus = $_POST['campus'];
    $department = $_POST['department'];
    $post = $_POST['post'];

    $cvName = $_FILES['cv']['name'];
    $cvTmp = $_FILES['cv']['tmp_name'];
    $uploadDir = "uploads/";
    $cvPath = $uploadDir . basename($cvName);

    if (empty($username) || empty($email) || empty($password)) {
        die("Error: All fields are required!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format.");
    }

    if (move_uploaded_file($cvTmp, $cvPath)) {
        $sql = "INSERT INTO users (username, email, password, campus, department, post, cv_filename)
                VALUES ('$username', '$email', '$password', '$campus', '$department', '$post', '$cvName')";
        $conn->query($sql);
        echo "Application submitted!";
    } else {
        echo "File upload failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>University Application Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script>
    function loadDepartments(campusId) {
        fetch("fetch_departments.php?campus_id=" + campusId)
            .then(res => res.text())
            .then(data => document.getElementById("department").innerHTML = data);
    }

    function loadPosts(deptId) {
        fetch("fetch_posts.php?dept_id=" + deptId)
            .then(res => res.text())
            .then(data => document.getElementById("post").innerHTML = data);
    }
    </script>
</head>
<body class="p-4">
    <div class="container">
        <h2>University Application Form</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="Enter your username" class="form-control mb-2" required>
            <input type="email" name="email" placeholder="Enter your email" class="form-control mb-2" required>
            <input type="password" name="password" placeholder="Enter your password" class="form-control mb-2" required>

            <input type="file" name="cv" class="form-control mb-2" required>

            <select name="campus" id="campus" class="form-control mb-2" onchange="loadDepartments(this.value)" required>
                <option value="">Choose a campus</option>
                <?php
                $res = $conn->query("SELECT * FROM campuses");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
                ?>
            </select>

            <select name="department" id="department" class="form-control mb-2" onchange="loadPosts(this.value)" required>
                <option value="">Choose a department</option>
            </select>

            <select name="post" id="post" class="form-control mb-2" required>
                <option value="">Choose a post</option>
            </select>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</body>
</html>
