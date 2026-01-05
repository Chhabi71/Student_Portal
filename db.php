<?php
// $host = "localhost";
// $username = "root";
// $password = "";
// $dbname = "student_portal";


$host = "localhost";
$dbname = "np03cs4a240358";
$username = "np03cs4a240358";    
$password = "vox4lZ1bVa"; 


try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
