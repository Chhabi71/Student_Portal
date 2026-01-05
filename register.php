<?php
session_start();
require "db.php";

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "dark";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST["student_id"];
    $name = $_POST["name"];
    $password = $_POST["password"];

    // hash password
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO student (student_id, full_name, password_hash)
            VALUES (:student_id, :full_name, :password_hash)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':student_id'   => $student_id,
            ':full_name'    => $name,
            ':password_hash'=> $hash
        ]);

        header("Location: login.php");
        exit;

    } catch (PDOException $e) {

        if ($e->getCode() === '23000') {
            $error = "This Student ID is already registered.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $theme; ?>">

<div class="container">
<h2>Register</h2>

<?php 
if(!empty($error)) {
    echo "<p class='error-msg'>$error</p>";
}
?>

<form method="post">
    <label>Student ID:</label>
    <input type="text" name="student_id" required>

    <label>Full Name:</label>
    <input type="text" name="name" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Register">
</form>

<a href="login.php">Already registered? Login</a>
</div>

</body>
</html>
