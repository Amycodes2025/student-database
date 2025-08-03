<!-- Connecting php with database -->
<?php
$host = "localhost";
$user = "root";
$password = "5678";
$database = "student-catalogue";
$conn = mysqli_connect($host, $user, $password, $database);
if(!$conn){
    die ("Unable to Connect: " . mysqli_connect_error());
}
?>