<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../index.php');
    exit();
}

$message = '';
$errors = [];

if ($_POST) {
    
    if (strlen($_POST['name']) < 2 || !preg_match('/^[A-Za-z\s]+$/', $_POST['name'])) {
        $errors[] = "Name must be at least 2 characters and contain only alphabets";
    }
    
    
    if (!preg_match('/^REG-\d{4}-\d{4}$/', $_POST['registration_number'])) {
        $errors[] = "Registration number must be in format REG-YYYY-NNNN";
    }
    
    
    if ($_POST['age'] < 18 || $_POST['age'] > 25) {
        $errors[] = "Age must be between 18-25 years";
    }
    
   
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $_POST['email'])) {
        $errors[] = "Please enter a valid email address";
    }
    
    
    if (!preg_match('/^\d{10}$/', $_POST['phone'])) {
        $errors[] = "Phone number must be exactly 10 digits";
    }
    
    
    if (empty($errors)) {
        require_once '../config/database.php';
        
        try {
            $stmt = $pdo->prepare("INSERT INTO students (name, registration_number, age, email, phone, course) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['name'],
                $_POST['registration_number'], 
                $_POST['age'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['course']
            ]);
            $message = "Student registered successfully!";
            
            $_POST = [];


        } catch(PDOException $e) {
            $error_message = $e->getMessage();
            if (strpos($error_message, 'registration_number') !== false) {
                $errors[] = "Registration number already exists!";
            } elseif (strpos($error_message, 'email') !== false) {
                $errors[] = "Email already exists!";
            } else {
                $errors[] = "Registration failed!";
            }
        }
    }
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<div style="max-width: 500px; margin: 0px auto; padding: 20px;">
    <h1 style="text-align: center;">Student Registration</h1>
    
    <?php if ($message): ?>
        <p style="color: green; text-align: center;"><?php echo $message; ?></p>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div style="color: red; text-align: center; margin-bottom: 15px;">
            <?php foreach($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin: 10px ;">
            Name: <input type="text" name="name" value="<?php echo $_POST['name'] ; ?>" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin: 10px ;">
            Registration Number: <input type="text" name="registration_number" value="<?php echo $_POST['registration_number'] ; ?>" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin: 10px ;">
            Age: <input type="number" name="age" value="<?php echo $_POST['age'] ; ?>" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin: 10px ;">
            Email: <input type="email" name="email" value="<?php echo $_POST['email'] ; ?>" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin: 10px ;">
            Phone: <input type="text" name="phone" value="<?php echo $_POST['phone'] ; ?>" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin: 10px ;">
            Course: <select name="course" required style="width: 100%; padding: 8px;">
                <option value="">Select Course</option>
                <option value="Computer Science" <?php echo ($_POST['course'] ) == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                <option value="Information Technology" <?php echo ($_POST['course'] ) == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                <option value="Electronics" <?php echo ($_POST['course']) == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                <option value="Mechanical Engineering" <?php echo ($_POST['course'] ) == 'Mechanical Engineering' ? 'selected' : ''; ?>>Mechanical Engineering</option>
                <option value="Civil Engineering" <?php echo ($_POST['course']) == 'Civil Engineering' ? 'selected' : ''; ?>>Civil Engineering</option>
            </select>
        </div>
        
        <button type="submit" style="width: 100%; padding: 10px; background: blue; color: white;  margin-top: 10px;">Register Student</button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" style="background: grey; color: white; padding: 10px 15px;">Back to Dashboard</a>
    </div>
</div>