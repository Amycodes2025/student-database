<?php
include 'dbConnect.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
    $data = mysqli_fetch_assoc($result);
}else{
    echo "No id provided";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class = "container mt-5">
        <h2>Update Student</h2>
        <form action="modify.php" method = "POST">
            <div class = "mb-3">
                <input type="hidden" class = "form-control" name = "id" value = "<?php echo $data['id']?>" required>
            </div>
            <div class = "mb-3">
                <input type="text"  class = "form-control" name = "name" value = "<?php echo $data['name']?>" required>
            </div>
            <div class = "mb-3">
                <input type="text"  class = "form-control" name = "rollno" value = "<?php echo $data['rollno']?>" required>
            </div>
            <div class = "mb-3">
                <input type="email"  class = "form-control" name = "email" value = "<?php echo $data['email']?>" required>
            </div>
            <div class = "mb-3">
                <input type="text"  class = "form-control" name = "class" value = "<?php echo $data['class']?>" required>
            </div>
            <button type = "submit" class = "btn btn-primary">update</button>
            <a href="index.php" class = "btn btn-secondary">cancel</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>