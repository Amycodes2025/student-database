<?php
// Remove student from database and home page(index.php)
include 'dbConnect.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM students where id = $id");

header("Location: index.php");
?>