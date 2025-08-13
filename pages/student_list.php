<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../index.php');
    exit();
}

require_once '../config/database.php';
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div style="max-width: 1000px; margin: 50px auto; ">
    <h1 style="text-align: center;">Student List</h1>
    
    <table style="width: 100%; margin: 20px ;">
        <tr>
            <th style="border: 1px solid black; padding: 10px;">Name</th>
            <th style="border: 1px solid black; padding: 10px;">Reg Number</th>
            <th style="border: 1px solid black; padding: 10px;">Age</th>
            <th style="border: 1px solid black; padding: 10px;">Email</th>
            <th style="border: 1px solid black; padding: 10px;">Phone</th>
            <th style="border: 1px solid black; padding: 10px;">Course</th>
        </tr>
        
        <?php
        $stmt = $pdo->query("SELECT * FROM students");
        while ($student = $stmt->fetch()) {
            echo "<tr>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['name'] . "</td>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['registration_number'] . "</td>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['age'] . "</td>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['email'] . "</td>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['phone'] . "</td>";
            echo "<td style='border: 1px solid black; padding: 8px;'>" . $student['course'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" style="background: grey; color: white; padding: 10px 15px; text-decoration: none;">Back to Dashboard</a>
    </div>
</div>