<!-- Inserts new studennt into database -->
<?php
include 'dbConnect.php';
$name = $_POST['name'];
$rollno = $_POST['rollno'];
$email = $_POST['email'];
$class = $_POST['class'];

$sql = "INSERT INTO students(name, rollno, email, class) VALUES ('$name','$rollno','$email','$class')";
mysqli_query($conn, $sql);

// Display student on index.php(home page)
header("Location: index.php");
?>