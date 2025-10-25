<?php

session_start();

if (!isset($_SESSION['email'])) {
    header("location: index.php");
    exit();
}

// Check if user is a lecturer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'lecturer') {
    header("Location: student_dashboard.php");
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'attendance_tracker');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

date_default_timezone_set('Africa/Blantyre');

$lecturer_id = $_SESSION['user_id'];
$lecturer_name = $_SESSION['name'] ?? 'Lecturer';

// Update expired sessions to ENDED status
$update_sql = "UPDATE sessions 
               SET status = 'active' 
               WHERE status = 'ACTIVE' 
               AND end_time < NOW()";
mysqli_query($conn, $update_sql);

// Get count of ACTIVE sessions
$active_sessions_sql = "SELECT COUNT(*) as count FROM sessions 
                        WHERE lecturer_id = $lecturer_id 
                        AND status = 'ACTIVE'";
$active_result = mysqli_query($conn, $active_sessions_sql);
$active_count = mysqli_fetch_assoc($active_result)['count'];

// Get total sessions created TODAY
$today_sessions_sql = "SELECT COUNT(*) as count FROM sessions 
                       WHERE lecturer_id = $lecturer_id 
                       AND DATE(start_time) = CURDATE()";
$today_result = mysqli_query($conn, $today_sessions_sql);
$today_count = mysqli_fetch_assoc($today_result)['count'];

// Get total students
$students_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'student'";
$students_result = mysqli_query($conn, $students_sql);
$total_students = mysqli_fetch_assoc($students_result)['count'];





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

    

    <!-- TOP NAVIGATION - ADD THIS -->
    <div class="top-nav">
       
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showSection('dashboard-section')">
                Dashboard
            </button>
            <button class="nav-tab" onclick="showSection('create-session-section')">
                Create Session
            </button>
            <button class="nav-tab" onclick="showSection('active-sessions-section')">
                Active Sessions
            </button>
            <button class="nav-tab" onclick="showSection('reports-section')">
                Reports
            </button>
            <button class="nav-tab" onclick="showSection('all-sessions-section')">
                All Sessions
            </button>
        </div>

        </div>
        
        <div class="logout-area">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>





    <div class="main-content">

        <!--show dashboard content automatically -->
        <div id="dashboard-section" class="content-section active">

            <h1 class="page-heading">Welcome </h1>

            <!-- Dashboard Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">🔴</div>
                    <div class="stat-number"><?php echo $active_count; ?></div>
                    <div class="stat-label">Active Sessions</div>
                </div>

               <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-number"><?php echo $today_count; ?></div>
                    <div class="stat-label">Sessions Today</div>
                </div>

            </div>

        </div>

    </div>

        <!-- create SESSION SECTION -->
        <div id="create-session-section" class="content-section">
            <div class="form-box">
                <h2>Create Attendance Session</h2>
                
                <form method="POST" action="create_session.php">
                    <label>Module Code</label>
                    <input type="text" name="module_code" placeholder="e.g., ELE-WED-221" required>

                    <label>Session Duration (minutes)</label>
                    <input type="number" name="duration" placeholder="30" min="1" required>

                    <button type="submit">Create Session</button>
                </form>
            </div>
            <?php if (isset($_SESSION['created_sessions'])
                && count($_SESSION['created_sessions']) > 0):
            ?>
            <div id="created-sessions" class="created-sessions-container">
                <h2 class="sessions-heading">Created Sessions</h2>
                
                <?php foreach ($_SESSION['created_sessions'] as $session): ?>
                <div class="session-card">
                    <div class="session-header">
                        <div class="session-left">
                            <span class="status-badge active"><?php echo $session['status']; ?></span>
                            <span class="session-label">Session #<?php echo $session['session_number']; ?></span>
                        </div>
                        <div class="session-right">
                            <div class="duration-large"><?php echo $session['duration']; ?></div>
                            <div class="duration-label">minutes</div>
                        </div>
                    </div>
                    
                    <div class="module-code"><?php echo $session['module_code']; ?></div>
                    
                    <div class="session-info">
                        <div class="info-item">
                            <span class="icon">📅</span>
                            <span><?php echo $session['created_date']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="icon">🕐</span>
                            <span><?php echo $session['duration']; ?> minutes</span>
                        </div>
                    </div>
                    
                    <div class="session-times">
                        <div class="time-info">
                            <strong>Start:</strong> <?php echo $session['start_time']; ?>
                        </div>
                        <div class="time-info">
                            <strong>End:</strong> <?php echo $session['end_time']; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>


        </div>
        
        <div class="sessions-list">
            <?php
            $result = mysqli_query($conn, "SELECT s.*, COUNT(DISTINCT a.student_id) as attended FROM sessions s LEFT JOIN attendance a ON s.id = a.session_id WHERE s.lecturer_id = $lecturer_id AND s.status = 'ACTIVE' GROUP BY s.id");
            
            while ($s = mysqli_fetch_assoc($result)): ?>
                <div class="session-card">
                    <h3><?php echo $s['module_code']; ?></h3>
                    <p>Status: ACTIVE</p>
                    <p><?php echo $s['attended']; ?>/<?php echo $total_students; ?> present</p>
                </div>
            <?php endwhile; ?>
        </div>
        
        <div class="sessions-list">
            <?php
            $result = mysqli_query($conn, "SELECT s.*, COUNT(DISTINCT a.student_id) as attended FROM sessions s LEFT JOIN attendance a ON s.id = a.session_id WHERE s.lecturer_id = $lecturer_id AND DATE(s.start_time) = CURDATE() GROUP BY s.id ORDER BY s.start_time DESC");
            
            while ($s = mysqli_fetch_assoc($result)): ?>
                <div class="session-card">
                    <h3><?php echo $s['module_code']; ?></h3>
                    <p>Status: <strong><?php echo $s['status']; ?></strong></p>
                    <p>Time: <?php echo date('h:i A', strtotime($s['start_time'])); ?> - <?php echo date('h:i A', strtotime($s['end_time'])); ?></p>
                    <p>Attendance: <strong><?php echo $s['attended']; ?>/<?php echo $total_students; ?></strong></p>
                </div>
            <?php endwhile; ?>
        </div>




        <script src="script1.js"></script>


</body>

</html>