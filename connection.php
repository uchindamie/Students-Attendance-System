<?php 
    $servername = "localhost";
    $username = "root";
    $password = "";  // Empty for XAMPP default
    $database = "attendance_tracker";

    // Create connection
    $con = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }
    
    //echo "Connection successful";
?>