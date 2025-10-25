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


    <div class="main-content">

        <!--show dashboard content automatically -->
        <div id="dashboard-section" class="content-section active">

            <h1 class="page-heading">Welcome to Lecturer Dashboard</h1>

            <!-- Dashboard Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number">25</div>
                    <div class="stat-label">Total Students</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number">5</div>
                    <div class="stat-label">Total Courses</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number">15</div>
                    <div class="stat-label">Classes This Week</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-number">92%</div>
                    <div class="stat-label">Avg Attendance</div>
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

                    <!-- Class, Subject, Date, Load Button -->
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
            </div>



        </div>



        <div class="main-content">

    <!-- ADD THIS TOP NAVIGATION -->
    <div class="top-nav">
        <div class="nav-brand">
            <h2>📚 Attendance System</h2>
        </div>
        
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showSection('dashboard-section')">
                <span class="tab-icon">🏠</span>
                <span>Dashboard</span>
            </button>
            <button class="nav-tab" onclick="showSection('create-session-section')">
                <span class="tab-icon">➕</span>
                <span>Create Session</span>
            </button>
            <button class="nav-tab" onclick="showSection('active-sessions-section')">
                <span class="tab-icon">📋</span>
                <span>Active Sessions</span>
            </button>
            <button class="nav-tab" onclick="showSection('reports-section')">
                <span class="tab-icon">📊</span>
                <span>Reports</span>
            </button>
            <button class="nav-tab" onclick="showSection('all-sessions-section')">
                <span class="tab-icon">📁</span>
                <span>All Sessions</span>
            </button>
        </div>
        
        <div class="nav-right">
            <span class="user-name">👤 <?php echo htmlspecialchars($lecturer_name); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <!-- Your dashboard content starts here -->

        <!--<input type="checkbox" id="menu-toggle">

        <div class="overlay"></div>

        <label for="menu-toggle" class="toggle">

            <span class="top_line common"></span>
            <span class="middle_line common"></span>
            <span class="bottom_line common"></span>
        </label>



        <div class="slide">
            <h2>MENU</h2>

            <ul>
                <li><a href="trial.php" class="active">Dashboard</a></li>

                <li><a href="students.php">Students</a></li>

                <li><a href="attendance.php">Attendance</a></li>

                <li><a href="logout.php" class="logout-link">Logout</a></li>
            </ul>

        </div>-->



        <script src="script1.js"></script>


</body>

</html>