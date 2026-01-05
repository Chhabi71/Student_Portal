<?php
session_start();
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "dark";

require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST["student_id"];
    $password   = $_POST["password"];

    $sql = "SELECT password_hash FROM student WHERE student_id = :student_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':student_id' => $student_id]);

    $storedhash = $stmt->fetchColumn();

    if ($storedhash && password_verify($password, $storedhash)) {

        $_SESSION["logged_in"] = true;
        $_SESSION["student_id"] = $student_id;

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $theme; ?>">


<h2>Login</h2>

<form method="post">

<?php 
if(!empty($error)) {
    echo "<p class='error-msg'>$error</p>";
}
?>

    <label>Student ID:</label>
    <input type="text" name="student_id" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">
</form>


<a href="register.php">Register</a>

</body>
</html>
