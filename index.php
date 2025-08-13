<?php
session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: pages/dashboard.php');
    exit();
}

$error = '';

if (isset($_SESSION['lockout_time']) && time() < $_SESSION['lockout_time']) {
    $remaining = $_SESSION['lockout_time'] - time();
    $error = "System locked. Try again in " . ceil($remaining / 60) . " minutes.";
} else {
    if (isset($_SESSION['lockout_time']) && time() >= $_SESSION['lockout_time']) {
        unset($_SESSION['lockout_time']);
        unset($_SESSION['failed_attempts']);
    }

    if ($_POST)  {
        if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin') {

            unset($_SESSION['failed_attempts']);
            $_SESSION['admin_logged_in'] = true;
            header('Location: pages/dashboard.php');
            exit();
        } else {

            $_SESSION['failed_attempts'] = ($_SESSION['failed_attempts'] ) + 1;
            
            if ($_SESSION['failed_attempts'] >= 3) {
                $_SESSION['lockout_time'] = time() + 300; 
                $error = 'Too many failed attempts. System locked for 5 minutes.';

            } else {
                $remaining = 3 - $_SESSION['failed_attempts'];
                $error = "Invalid credentials! $remaining attempts remaining.";
            }
        }
    }
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div style="max-width: 400px; margin: 0px auto; padding: 20px;">
    <h1 style="text-align: center;">School Management System</h1>

    <?php if ($error): ?>
        <p style="color: red; text-align: center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        Username: <input type="text" name="username" required style="width: 100%; padding: 8px; margin: 5px ;"><br>
        Password: <input type="password" name="password" required style="width: 100%; padding: 8px; margin: 5px ;"><br>
        <button type="submit" style="background: blue; color: white; width: 100%; padding: 10px; margin-top: 10px; ">Login</button>
    </form>
</div>