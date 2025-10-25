<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="styles1.css">

</head>
<body>
    
    <div class="page">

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

                <li><a href="students.php">Students</a></li>

                <li><a href="attendance.php" class="active">Attendance</a></li>

                <li><a href="logout.php" class="logout-link">Logout</a></li>
            </ul>

        </div>
        <!-- End of Sidebar -->

        <div class="header-area">
            <h1 class="page-header"> Take Attendance </h1> 
        </div> 
            
        <div class="session-area">
            <div class="control-item">
                <label>Subject:</label>
            <select class="form-select">
                <option>Web Development</option>
                <option>Database Systems</option>
                <option>Software Engineering</option>
            </select>
        </div>

        <div class="control-item">
            <label>Class:</label>
            <select class="form-select">
                <option>BECE2</option>
                <option>BECE3</option>
                <option>BECE4</option>
            </select>
            </div>
    
        <div class="control-item">
            <label>Date:</label>
            <input type="date" class="form-input" value="2021-08-10">
         </div>
    
        <button class="load-btn">Load</button>
</div>




<!-- attendance is hiddden

        <div id="attendance-section" class="content-section">
            <div class="content-box">
            <h1>Attendance</h1>
            <p>Course management will appear here.</p>
            </div>
        </div>-->


    <script src="script1.js"></script>
</body>
</html>