<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

// If a session exists, don't auto-redirect. Instead show options
$already_logged_in = false;
$logged_in_name = '';
if (isset($_SESSION['user_id']) && !isset($_GET['force'])) {
    $already_logged_in = true;
    $logged_in_name = isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'login') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and password are required!";
    } else {
        $login_query = "SELECT id, name, email, password FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $login_query);

        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                // Check if user has set a budget
                $budget_check = "SELECT id FROM budgets WHERE user_id = " . $user['id'];
                $budget_result = mysqli_query($conn, $budget_check);
                
                if (mysqli_num_rows($budget_result) == 0) {
                    // No budget set, redirect to set budget page
                    header('Location: set.php');
                } else {
                    // Budget exists, go to dashboard
                    header('Location: dashboard.php');
                }
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "No account found with that email!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Varsity Expenses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 15px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .login-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
            text-align: center;
        }

        .login-header img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        .login-header h1 {
            font-size: 1.8em;
            color: #2563eb;
            margin: 0;
            word-wrap: break-word;
        }

        .login-form {
            background: transparent;
            padding: 0;
            margin-top: 25px;
        }

        .login-form .form-group {
            margin-bottom: 18px;
        }

        .login-form label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95em;
        }

        .login-form input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-form input:focus {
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

        .btn-login {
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

        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-register {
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

        .btn-register:hover {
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

        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: #9ca3af;
            font-size: 0.85em;
            font-weight: 500;
            letter-spacing: 1px;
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

        @media (max-width: 480px) {
            .back-button {
                top: 12px;
                left: 12px;
                padding: 8px 12px;
                font-size: 0.85em;
            }
            .login-card {
                padding: 25px 15px;
                border-radius: 12px;
            }

            .login-header h1 {
                font-size: 1.4em;
            }

            .login-form input {
                padding: 11px 12px;
                font-size: 16px;
            }

            .btn-login, .btn-register {
                padding: 11px;
                font-size: 0.95em;
            }
        }
    </style>
</head>
<body class="hero-bg">
    <a href="index.php" class="back-button">← Back</a>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="Logo%20expense.jpg" alt="Expense Logo"/>
                <h1>Varsity Expense Tracker</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert-message alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-message alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if ($already_logged_in): ?>
                <div class="alert-message alert-success">
                    You are already signed in as <strong><?php echo $logged_in_name; ?></strong>.
                </div>

                <div style="display:flex;gap:12px;margin-bottom:18px;">
                    <a href="dashboard.php" class="btn-login" style="flex:1;text-align:center;">Continue to Dashboard</a>
                    <a href="logout.php?next=login.php" class="btn-register" style="flex:1;text-align:center;">Logout &amp; Login</a>
                </div>

                <div style="color:#6b7280;font-size:0.95em;">If you want to sign in as a different user or create a new account, click "Logout &amp; Login" first.</div>

            <?php endif; ?>

            <?php if (!$already_logged_in): ?>
            <form method="POST" action="login.php" id="loginForm" class="login-form">
                <input type="hidden" name="form_type" value="login">

                <div class="form-group">
                    <label for="login_email">Email</label>
                    <input type="email" id="login_email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-login">Login</button>
                    <a href="register.php" class="btn-register" id="toRegister">Create Account</a>
                </div>
            </form>
            <?php endif; ?>

            <div class="login-footer">
                THE TRACKER YOU CAN TRUST
            </div>
        </div>
    </div>

    <script src="main.js"></script>
</body>
</html>
