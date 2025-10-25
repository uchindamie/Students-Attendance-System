<?php
session_start();

date_default_timezone_set('Africa/Blantyre');

// Check if logged in
if (!isset($_SESSION['email'])) {
    header("location: index.php");
    exit();
}

// Check if user_id exists in session
if (!isset($_SESSION['user_id'])) {
    die("Error: Please logout and login again to fix session.");
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'attendance_tracker');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $module_code = $conn->real_escape_string($_POST['module_code']);
    $duration = intval($_POST['duration']);
    $lecturer_id = $_SESSION['user_id'];
    
    // Calculate times
    $start_time = date('Y-m-d H:i:s');
    $end_time = date('Y-m-d H:i:s', strtotime("+$duration minutes"));
    
    // Insert session
    $sql = "INSERT INTO sessions (module_code, lecturer_id, start_time, end_time, duration, status) 
            VALUES ('$module_code', $lecturer_id, '$start_time', '$end_time', $duration, 'ACTIVE')";
    
    if ($conn->query($sql)) {
        $session_id = $conn->insert_id;
        
        // Get session count for this lecturer
        $count_sql = "SELECT COUNT(*) as total FROM sessions WHERE lecturer_id = $lecturer_id";
        $count_result = $conn->query($count_sql);
        $count_row = $count_result->fetch_assoc();
        $session_number = $count_row['total'];
        
        // Store in session for display
        $_SESSION['created_sessions'][] = [
            'session_number' => $session_number,
            'module_code' => $module_code,
            'duration' => $duration,
            'start_time' => date('h:i A', strtotime($start_time)),
            'end_time' => date('h:i A', strtotime($end_time)),
            'created_date' => date('M d, Y', strtotime($start_time)),
            'status' => 'ACTIVE'
        ];
        
        echo "<script>alert('Session created successfully!'); 
            window.location='trial.php#created-sessions';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.location='trial.php';</script>";
    }
}

$conn->close();
?>