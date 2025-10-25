<?php
    include 'connection.php';

    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];

        $sql="DELETE FROM students WHERE id='$id'";

        $result = mysqli_query($con,$sql);

        if($result){

            header('location:students.php');
            exit();
        }else{
            die("Error: " . mysqli_error($con));
        }

    }




?>