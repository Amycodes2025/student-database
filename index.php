<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel = "stylesheet" href = "style.css">
</head>
<body class = "bg-light">
    <!-- container -->
    <div class = "container mt-5">
        <h1 class = "text-center mb-4"><i class = "fas fa-user-graduate"></i> Student Catalogue</h1>
        <!-- Form -->
        <div class = "card shadow-sm p-4 mb-5">
            <h4>Insert a new Student</h4>
            <form action="insert.php" method = "POST">
                <!-- inputs in row -->
                <div class = "row">  
                     <!--input columns  -->
                    <div class = "col-md-3 mb-2" >  
                        <input type="text" name = "name" class = "form-control" placeholder = "Name" required>
                    </div>
                    <div class = "col-md-2 mb-2">  
                        <input type="text" name = "rollno" class = "form-control" placeholder = "RollNo" required>
                    </div>
                    <div class = "col-md-3 mb-2">  
                        <input type="text" name = "email" class = "form-control" placeholder = "Email" required>
                    </div>
                    <div class = "col-md-3 mb-2">  
                        <input type="text" name = "class" class = "form-control" placeholder = "Class" required>
                    </div>
                    <div class = "col-md-1 mb-2 w-100">  
                        <button type="submit" class = "btn btn-primary">Insert</button>
                    </div>               
                </div>
            </form>
        </div>
        <!-- Display Students -->
         <div class = "card shadow-sm p-4">
            <h4>Available Students <i class = "fas fa-book"></i></h4>
            <div class = "table-responsive">
                <!-- Table with student id, name, roll no, email, class, action -->
            <table class = "table table-bordered table-striped mt-5">
                <thead class = "table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>RollNo</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Modify</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Inserting from database -->
                    <?php
                    include 'dbConnect.php';
                    $result = mysqli_query($conn, "Select * FROM students");
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['rollno']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['class']}</td>
                        <td><a href = 'edit.php?id={$row['id']}'' class = 'btn btn-success btn-sm'>Edit</a></td>
                        <td><a href = 'remove.php?id={$row['id']}'' class = 'btn btn-danger btn-sm'>Remove</a></td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
            </div>
         </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>