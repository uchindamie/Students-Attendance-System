<?php 
    include 'connection.php';
    $id=$_GET['updateid'];

    
    $sql_fetch = "SELECT * FROM students WHERE id='$id'";
     $result_fetch = mysqli_query($con, $sql_fetch);
    $row = mysqli_fetch_assoc($result_fetch);


    if(isset($_POST['submit'])){

        $full_name=$_POST['name'];
        $reg_num=$_POST['reg_num'];
        $class=$_POST['class'];
        $email=$_POST['email'];
        

        $sql="UPDATE  students  SET full_name='$full_name',reg_num='$reg_num',email='$email', class='$class'
         WHERE id='$id'";
        

        $result = mysqli_query($con,$sql);

        if ($result){
            //echo "Data inserted successfully";
            header('location:students.php');
            exit();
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

    <link rel="stylesheet" href="styles1.css">
</head>
<body>
    <div class="container my-5" >

        <!-- Sidebar button and menu -->
        <input type="checkbox" id="menu-toggle">

        <div class="overlay"></div>

        <label for="menu-toggle" class="toggle">

            <span class="top_line common"></span>
            <span class="middle_line common"></span>
            <span class="bottom_line common"></span>
        </label>



        <div class="slide">
            <h2>MENU</h2>

            <ul>
                <li><a href="trial.php">Dashboard</a></li>

                <li><a href="students.php"  class="active">Students</a></li>

                <li><a href="attendance.php">Attendance</a></li>

                <li><a href="logout.php" class="logout-link">Logout</a></li>
            </ul>

        </div>
        <!-- End of Sidebar -->


        <form method="post">

            <div class="form-group">
                <label>Full name</label>
                <input type="text" class="form-control" placeholder="Enter student name" name="name" autocomplete="off" value="<?php echo $row['full_name']; ?>">
            </div>


             <div class="form-group">
                <label>Reg number</label>
                <input type="text" class="form-control" placeholder="Enter student reg number" name="reg_num" autocomplete="off" value="<?php echo $row['reg_num']; ?>">
            </div>


            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Enter student email" name="email" autocomplete="off" value="<?php echo $row['email']; ?>">
            </div>


             <div class="form-group">
                <label>Class</label>
                <select class="form-control" name="class" required>
                    <option value="">Select Class</option>
                    <option value="BECE2" <?php if($row['class'] == 'BECE2') echo 'selected'; ?>>BECE2</option>
                    <option value="BECE3" <?php if($row['class'] == 'BECE3') echo 'selected'; ?>>BECE3</option>
                    <option value="BECE4" <?php if($row['class'] == 'BECE4') echo 'selected'; ?>>BECE4</option>
                </select>
            </div>



            <button type="submit" name="submit" class="btn btn-primary my-5">
                Update
            </button>




        </form>


    </div>

    <script src="script1.js"></script>
</body>
</html>