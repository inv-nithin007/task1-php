<?php
session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: pages/dashboard.php');
    exit();
}

$error = '';

if ($_POST['username'] ?? false) {
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: pages/dashboard.php');
        exit();
    } else {
        $error = 'Invalid credentials!';
    }
}
?>

<div style="text-align: center; margin-top: 200px; ">
    <h1>School Management System - Login</h1>

    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>

    
</div>