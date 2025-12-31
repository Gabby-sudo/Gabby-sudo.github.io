<?php
session_start();
require_once 'db.php';



$host = "sql310.infinityfree.com";
$username = "if0_40548394";
$password = "Bgbioz53";
$database = "if0_40548394_varsity_tracker";

$error = '';
$success = '';

// Redirect legacy auth page to the new login page and force showing the form
header('Location: login.php?force=1');
exit();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form_type = $_POST['form_type'];
    
    if ($form_type == 'register') {
        $name = mysqli_real_escape_string($conn, trim($_POST['name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (empty($name) || empty($email) || empty($password)) {
            $error = "All fields are required!";
        } 
        elseif ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        }
        elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters long!!!";
        }
        else {
            $check_query = "SELECT id FROM users WHERE email = '$email'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                $error = "Email already registered! Please login instead.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_query = "INSERT INTO users (name, email, password) 
                                VALUES ('$name', '$email', '$hashed_password')";
                
                if (mysqli_query($conn, $insert_query)) {
                    $success = "Registration successful! Please login.";
                } else {
                    $error = "Registration failed: " . mysqli_error($conn);
                }
            }
        }
    }
    
    elseif ($form_type == 'login') {
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            $error = "Email and password are required!";
        } else {
            $login_query = "SELECT id, name, email, password FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $login_query);
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = "Invalid password!";
                }
            } else {
                $error = "No account found with that email!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Varsity Expenses - Login/Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="hero-bg">
    <div class="container">
        <h1>Varsity Expense Tracker</h1>
        
        <?php if ($error): ?>
            <div class="alert-message alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert-message alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="cards-grid">
            <div class="card">
                <h2>Login</h2>
                <form method="POST" action="">
                    <input type="hidden" name="form_type" value="login">
                    
                    <div class="form-group">
                        <label for="login_email">Email:</label>
                        <input type="email" id="login_email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login_password">Password:</label>
                        <input type="password" id="login_password" name="password" required>
                    </div>
                    
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Register</h2>
                <form method="POST" action="">
                    <input type="hidden" name="form_type" value="register">
                    
                    <div class="form-group">
                        <label for="reg_name">Full Name:</label>
                        <input type="text" id="reg_name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg_email">Email:</label>
                        <input type="email" id="reg_email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg_password">Password:</label>
                        <input type="password" id="reg_password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn">Register</button>
                </form>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px; color: #6b7280;">
            <small>The Tracker You Can Trust</small>
        </div>
    </div>
</body>
</html>