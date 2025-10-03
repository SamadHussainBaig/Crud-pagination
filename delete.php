<?php
include('db.php');

// Check karo id aayi hai ya nahi
if (isset($_REQUEST['id'])) {
    $id = intval($_REQUEST['id']);
} else {
    die("<h1>Error: ID not provided!</h1>");
}

// Query delete
$sql = "DELETE FROM `sam-tbl` WHERE id='$id' ";

if (mysqli_query($connection, $sql)) {
    header("Location: read.php"); // Delete ke baad list pe wapas
    exit();
} else {
    echo "❌ Error: " . mysqli_error($connection);
}
?>
