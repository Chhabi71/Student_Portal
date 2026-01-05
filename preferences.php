<?php
session_start();

if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : "dark";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $selected = $_POST["theme"];

    // save cookie for 30 days
    setcookie("theme", $selected, time() + 86400 * 30);

    // refresh page so theme updates
    header("Location: preferences.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Theme Preference</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo $theme; ?>">

<div class="container">
    <h2>Select Theme</h2>

    <form method="post" action="">
        <label>
            <input type="radio" name="theme" value="light"
                <?php if($theme=="light") echo "checked"; ?>>
            Light Mode
        </label><br>

        <label>
            <input type="radio" name="theme" value="dark"
                <?php if($theme=="dark") echo "checked"; ?>>
            Dark Mode
        </label><br>

        <input type="submit" value="Save Theme">
    </form>

    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
