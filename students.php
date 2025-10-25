
<?php
include 'connection.php';
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="styles1.css">
</head>

<body>

    <div class="container">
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

        <!--<button class="btn btn-primary my-5"> <a href="create.php" class="text-light"> Add Student</a> </button>-->
        <div class="d-flex justify-content-between align-items-center my-5">
            <button class="btn btn-primary">
                <a href="create.php" class="text-light">Add Student</a>
            </button>
            
            <form method="GET" class="d-flex gap-2">
                <select name="class" class="form-select" style="width: 200px;">
                    <option value="">All Classes</option>
                    <option value="BECE2" <?php if(isset($_GET['class']) && $_GET['class']=='BECE2') echo 'selected'; ?>>BECE2</option>
                    <option value="BECE3" <?php if(isset($_GET['class']) && $_GET['class']=='BECE3') echo 'selected'; ?>>BECE3</option>
                    <option value="BECE4" <?php if(isset($_GET['class']) && $_GET['class']=='BECE4') echo 'selected'; ?>>BECE4</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>
        </div>

        <table class="table">
            <thead>


                <tr>
                    <th>ID</th>
                    <th>Full_Name</th>
                    <th>Reg_num</th>
                    <th>Class</th>
                    <th>Email</th>
                    <th>Action</th>

                </tr>
            </thead>

            <tbody>
                <?php

                //$sql = "Select * from students";

                // Check if a class filter is selected
                if(isset($_GET['class']) && $_GET['class'] != ''){
                    $class_filter = $_GET['class'];
                    $sql = "SELECT * FROM students WHERE class='$class_filter' ORDER BY reg_num";
                } else {
                    $sql = "SELECT * FROM students ORDER BY reg_num";
                }

                $result = mysqli_query($con, $sql);
                if ($result) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $full_name = $row['full_name'];
                        $reg_num = $row['reg_num'];
                        $class = $row['class'];
                        $email = $row['email'];


                        echo '
                                        <tr>
                                            <td>' . $id . '</td>
                                            <td>' . $full_name . '</td>
                                            <td>' . $reg_num . '</td>
                                             <td>'. $class . '</td>
                                            <td>' . $email . '</td>
                                             <td> 
                                                <button class="btn btn-primary"><a href="update.php? updateid=' . $id . '"class="text-light">Edit</a></button>
                                                <button class="btn btn-danger"><a href="delete.php? deleteid=' . $id . ' class="text-light">Delete</a></button>
                                             </td>
                
                                        </tr>';
                    }

                }

                ?>


            </tbody>



        </table>



    </div>

    <script src="script1.js"></script>
</body>

</html>