<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

// If a session exists, don't auto-redirect. Show choices instead
$already_logged_in = false;
$logged_in_name = '';
if (isset($_SESSION['user_id']) && !isset($_GET['force'])) {
    $already_logged_in = true;
    $logged_in_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'register') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long!";
    } else {
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = "Email already registered! Please login instead.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

            if (mysqli_query($conn, $insert_query)) {
                // Registration successful. Do NOT auto-login—prompt user and send them to login page.
                $success = "Account created successfully! Redirecting to login...";
                // Use an HTTP Refresh header to redirect after 2 seconds (safe here because no output has been sent yet)
                header("Refresh:2; url=login.php");
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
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
    <title>Register - Varsity Expenses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .register-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 15px;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .register-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
            text-align: center;
        }

        .register-header img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        .register-header h1 {
            font-size: 1.8em;
            color: #2563eb;
            margin: 0;
            word-wrap: break-word;
        }

        .register-form {
            background: transparent;
            padding: 0;
            margin-top: 25px;
        }

        .register-form .form-group {
            margin-bottom: 18px;
        }

        .register-form label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95em;
        }

        .register-form input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .register-form input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-register {
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            width: 100%;
            text-align: center;
        }

        .btn-register:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-back {
            padding: 12px;
            background: #f3f4f6;
            color: #2563eb;
            border: 2px solid #2563eb;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            width: 100%;
            text-align: center;
            display: inline-block;
        }

        .btn-back:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        .alert-message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95em;
            font-weight: 500;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #22c55e;
        }

        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.9);
            color: #2563eb;
            border: 2px solid #2563eb;
            border-radius: 8px;
            font-size: 0.9em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .back-button:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        /* Mobile responsiveness */
        @media (max-width: 480px) {
            .register-card {
                padding: 25px 15px;
                border-radius: 12px;
            }

            .register-header h1 {
                font-size: 1.4em;
            }

            .register-form input {
                padding: 11px 12px;
                font-size: 16px;
            }

            .btn-register, .btn-back {
                padding: 11px;
                font-size: 0.95em;
            }

            .back-button {
                top: 12px;
                left: 12px;
                padding: 8px 12px;
                font-size: 0.85em;
            }
        }

        @media (max-width: 600px) {
            .register-container {
                padding: 10px;
            }

            .register-card {
                max-width: 100%;
            }
        }
    </style>
</head>
<body class="hero-bg">
    <a href="index.php" class="back-button">← Back</a>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="jojo.mp4" type="video/mp4">
    </video>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <img src="Logo%20expense.jpg" alt="Expense Logo"/>
                <h1>Register</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert-message alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-message alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($already_logged_in): ?>
                <div class="alert-message alert-success">
                    You are already signed in as <strong><?php echo $logged_in_name; ?></strong>.
                </div>
                <div style="display:flex;gap:12px;margin-bottom:18px;">
                    <a href="dashboard.php" class="btn-register" style="flex:1;text-align:center;">Continue to Dashboard</a>
                    <a href="logout.php?next=register.php" class="btn-back" style="flex:1;text-align:center;">Logout &amp; Register</a>
                </div>
                <div style="color:#6b7280;font-size:0.95em;">Click "Logout &amp; Register" to sign out first, then create a new account.</div>
            <?php else: ?>

            <form method="POST" action="register.php" id="registerForm" class="register-form">
                <input type="hidden" name="form_type" value="register">

                <div class="form-group">
                    <label for="reg_name">Full Name</label>
                    <input type="text" id="reg_name" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="reg_email">Email</label>
                    <input type="email" id="reg_email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="password" placeholder="At least 8 characters" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-register">Create Account</button>
                    
                    <a href="login.php" class="btn-back">Back to Login</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- <script src="main.js"></script> -->
</body>
</html>