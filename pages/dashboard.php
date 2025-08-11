<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../index.php');
    exit();
}
?>

<div style="text-align: center; margin: 50px;">
    <h1>Admin Dashboard</h1>
    <p>Welcome to School Management System!</p>
    <p>You are successfully logged in as admin.</p>

    <div style="margin: 30px 0;">
        <a href="student_registration.php" style="background: grey; color: white; padding: 10px 15px;">Add New Student</a>
        <a href="student_list.php" style="background: grey; color: white; padding: 10px 15px; ">View All Students</a>
        <a href="logout.php" style="background: grey; color: white; padding: 10px 15px; ">Logout</a>
    </div>

    <hr>
    
    <h3>Quick Stats</h3>
    <?php
    require_once '../config/database.php';
    
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
        $total_students = $stmt->fetch()['total'];
        
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM courses");
        $total_courses = $stmt->fetch()['total'];
        
        echo "<p>Total Students: <strong>$total_students</strong></p>";
        echo "<p>Available Courses: <strong>$total_courses</strong></p>";
        
    } catch(PDOException $e) {
        echo "<p style='color: red;'>Error loading stats: " . $e->getMessage() . "</p>";
    }
    ?>
</div>