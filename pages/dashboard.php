<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../index.php');
    exit();
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div style="text-align: center; max-width: 800px; margin: 100px auto; padding: 20px; ">
    <h1>Admin Dashboard</h1>

    <div style="margin: 40px ;display:flex; gap: 20px;justify-content: center;">
        <a href="student_registration.php" style="background: grey; color: white; padding: 10px 15px; display: inline-block; ">Add New Student</a>
        <a href="student_list.php" style="background: grey; color: white; padding: 10px 15px;  display: inline-block; ">View All Students</a>
        <a href="logout.php" style="background: grey; color: white; padding: 10px 15px;  display: inline-block; ">Logout</a>
    </div>

    <hr>

   
    <?php
    require_once '../config/database.php';
    
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
        $total_students = $stmt->fetch()['total'];
        

        
        echo "<p>Total Students: <strong>$total_students</strong></p>";
        
 
    ?>
</div>
</div>