<?php

include("db.php");

// if(isset($_POST['$mail_$_p'])) {
$name = $_POST['name'];
$mail = $_POST['mail'];
$phone = $_POST['number'];

$sql = "INSERT INTO `sam-tbl` (name, mail, phone) VALUES ('$name', '$mail', '$phone')";
 
if (mysqli_query($connection, $sql)) {
        // ✅ Redirect to read.php after success
        header("Location: read.php");
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($connection);
    }
mysqli_close($connection);
?>