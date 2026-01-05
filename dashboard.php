<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}

//theme 
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "dark";

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $theme; ?>">

<div class="container">
    <h2>Welcome to Dashboard</h2>

    <p>You are logged in as <strong><?php echo $_SESSION["student_id"]; ?></strong></p>

    <nav>
        <a href="dashboard.php">Home</a> |
        <a href="preferences.php">Set Theme</a> |
        <a href="dashboard.php?logout=1">Logout</a>
    </nav>
</div>

</body>
</html>
