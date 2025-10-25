<?php

session_start();

if (!isset($_SESSION['email'])) {
    header("location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lecturer_page</title>

    <link rel="stylesheet" href="styles1.css">


</head>


<body>
    
         <div class="logout-area">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

    <div class="main-content">

        <!--show dashboard content automatically -->
        <div id="dashboard-section" class="content-section active">

            <h1 class="page-heading">Welcome to Students Dashboard</h1>

            <!-- Dashboard Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    
                    
                    <div class="stat-label">Available Sessions</div>
                </div>




                <div class="stat-card">
                    
                    <div class="stat-label">marked attendance</div>
                </div>
            </div>







            <!--students is hidden -->
            <div id="students-section" class="content-section">
                <div class="content-box">
                    <h1>Students</h1>
                    <p>Student list will appear here.</p>
                </div>
            </div>



            <div id="attendance-section" class="content-section">
                <div class="page">
                    <!-- Blue Header -->
                    <div class="header-area">
                        <h1 class="page-header">Take Attendance</h1>
                    </div>

                    <!-- Class, Subject, Date, Load Button 
        <div class="session-area">
            <div class="control-item">
                <label>Class:</label>
                <select class="form-select">
                    <option>BECE2</option>
                    <option>BECE3</option>
                    <option>BECE4</option>
                </select>
            </div>

            <div class="control-item">
                <label>Subject:</label>
                <select class="form-select">
                    <option>Web Development</option>
                    <option>Database Systems</option>
                    <option>Programming</option>
                </select>
            </div>
            
            <div class="control-item">
                <label>Date:</label>
                <input type="date" class="form-input" value="2021-08-10">
            </div>
            
                 <button class="load-btn">Load</button>
                </div>
            </div>
        </div>-->



                </div>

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



                <script src="script1.js"></script>


</body>

</html>