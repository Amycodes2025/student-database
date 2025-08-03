<?php
include 'dbConnect.php';

$id = $_POST['id'];
$name = $_POST['name'];
$rollno = $_POST['rollno'];
$email = $_POST['email'];
$class = $_POST['class'];

$sql = "UPDATE students SET name = '$name', rollno = '$rollno', email = '$email', class = '$class' WHERE id = $id";
mysqli_query($conn, $sql);
header("Location: index.php");
