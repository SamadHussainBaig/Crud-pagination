<?php
include("db.php");

if (isset($_POST['update-btn'])) {
    $id    = intval($_POST['id']);
    $name  = $_POST['name'];
    $mail  = $_POST['mail'];
    $phone = $_POST['phone'];

    $sql = "UPDATE `sam-tbl` SET name='$name', mail='$mail', phone='$phone' WHERE id='$id'";

    if (mysqli_query($connection, $sql)) {
        header("Location: read.php"); // back to list
        exit();
    } else {
        echo "❌ Error: " . mysqli_error($connection);
    }
}
?>
