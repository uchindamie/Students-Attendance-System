<?php 
    include 'connection.php';
    if(isset($_POST['submit'])){

        $full_name=$_POST['name'];
        $reg_num=$_POST['reg_num'];
        $email=$_POST['email'];
        $class = $_POST['class'];
        

        $sql="INSERT INTO  students  (full_name,reg_num,email,class)
        VALUES('$full_name','$reg_num','$email', '$class')";

        $result = mysqli_query($con,$sql);

        if ($result){
            //echo "Data inserted successfully";
            header('location:students.php');
        }else{
            die("Error: " . mysqli_error($con));
        }
    }









?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add student</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container my-5" >
        <form method="post">

            <div class="form-group">
                <label>Full name</label>
                <input type=" text" class="form-control" placeholder="Enter student name" name="name" autocomplete="off">
            </div>


             <div class="form-group">
                <label>Reg number</label>
                <input type="text" class="form-control" placeholder="Enter student reg number" name="reg_num" autocomplete="off">
            </div>


            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Enter student email" name="email" autocomplete="off">
            </div>

            <div class="form-group">
                <label>Class</label>
                <select class="form-control" name="class" required>
                    <option value="">Select Class</option>
                    <option value="BECE2">BECE2</option>
                    <option value="BECE3">BECE3</option>
                    <option value="BECE4">BECE4</option>
                </select>
            </div>
            



            <button type="submit" name="submit" class="btn btn-primary my-5">
                Submit
            </button>




        </form>


    </div>
</body>
</html>