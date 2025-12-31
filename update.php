<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Check if user already has a budget set
$check_budget = "SELECT id, monthly_budget FROM budgets WHERE user_id = " . mysqli_real_escape_string($conn, $user_id);
$budget_result = mysqli_query($conn, $check_budget);
$existing_budget = $budget_result ? mysqli_fetch_assoc($budget_result) : null;

// If user has no existing budget, do not allow update here — send them to the initial set page
if (!$existing_budget) {
    header('Location: set.php');
    exit();
}

// Allow skipping via GET (e.g update.php?skip=1) for hosts where POST button values might not be reliable
if (isset($_GET['skip']) && $_GET['skip'] === '1') {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the action from hidden input or button
    $action = isset($_POST['action']) ? $_POST['action'] : (isset($_POST['submit_action']) ? $_POST['submit_action'] : '');
    
    // Handle form submission
    if (!empty($_POST['budget_amount'])) {
        $budget_amount = floatval($_POST['budget_amount']);
        
        // Validation: Budget must be greater than 0
        if ($budget_amount <= 0) {
            $error = "Budget amount must be greater than 0!";
        } else {
            $safe_user_id = intval($user_id);
            $safe_amount = floatval($budget_amount);
            
            // Check if budget record exists for user
            if ($existing_budget) {
                // Update existing budget
                $update_query = "UPDATE budgets SET monthly_budget = " . $safe_amount . ", updated_at = NOW() WHERE user_id = " . $safe_user_id;
            } else {
                // Insert new budget record
                $update_query = "INSERT INTO budgets (user_id, monthly_budget, created_at, updated_at) VALUES (" . $safe_user_id . ", " . $safe_amount . ", NOW(), NOW())";
            }
            
            // Execute query
            if (mysqli_query($conn, $update_query)) {
                $success = "Budget updated successfully! Redirecting to dashboard...";
                // Use JavaScript redirect with confirmation
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'dashboard.php';
                    }, 1200);
                </script>";
            } else {
                $error = "Database error: " . mysqli_error($conn);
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
    <title>Update Budget - Varsity Tracker</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .budget-container {
            max-width: 500px;
            width: 100%;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        }

        .budget-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .budget-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }

        .budget-header h1 {
            color: #2563eb;
            font-size: 1.8em;
            margin: 0 0 10px 0;
        }

        .budget-header p {
            color: #6b7280;
            font-size: 0.95em;
            margin: 0;
            line-height: 1.5;
        }

        .alert-message {
            padding: 14px 16px;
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

        .budget-card {
            background: #f9fafb;
            padding: 25px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95em;
        }

        .input-wrapper {
            display: flex;
            align-items: center;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px;
        }

        .input-wrapper:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .currency-symbol {
            padding: 0 12px;
            color: #6b7280;
            font-weight: 600;
            font-size: 1.1em;
        }

        .form-group input {
            flex: 1;
            border: none;
            padding: 12px 10px;
            font-size: 1em;
            outline: none;
            background: transparent;
        }

        .form-group input::placeholder {
            color: #d1d5db;
        }

        .form-group small {
            display: block;
            margin-top: 8px;
            color: #6b7280;
            font-size: 0.85em;
            line-height: 1.4;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .info-box {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
        }

        .info-box h4 {
            color: #1e40af;
            margin: 0 0 10px 0;
            font-size: 0.95em;
        }

        .info-box ul {
            color: #1e40af;
            margin: 0;
            padding-left: 20px;
            font-size: 0.9em;
            line-height: 1.6;
        }

        .info-box li {
            margin-bottom: 6px;
        }

        .existing-notice {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 20px;
            color: #92400e;
            font-size: 0.9em;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
        }

        .back-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .budget-container {
                padding: 25px;
            }

            .budget-header h1 {
                font-size: 1.5em;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="budget-container">
        <div class="back-link">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>

        <div class="budget-header">
            <div class="budget-icon">💰</div>
            <h1>Update Your Budget</h1>
            <p>Adjust your monthly spending limit</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-message alert-error">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-message alert-success">
                ✓ <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($existing_budget && !$success): ?>
            <div class="existing-notice">
                <strong>Current Budget: GH₵<?php echo number_format($existing_budget['monthly_budget'], 2); ?></strong>
                <br><small>Update your budget amount below</small>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <div class="budget-card">
            <form method="POST" action="">
                <input type="hidden" name="submit_action" value="update_budget">
                
                <div class="form-group">
                    <label for="budget_amount">New Monthly Budget Amount *</label>
                    <div class="input-wrapper">
                        <span class="currency-symbol">GH₵</span>
                        <input type="number" 
                               id="budget_amount" 
                               name="budget_amount" 
                               step="0.01" 
                               min="0.01"
                               placeholder="1000.00"
                               value="<?php echo $existing_budget ? $existing_budget['monthly_budget'] : ''; ?>"
                               required>
                    </div>
                    <small>Enter your new budget amount (must be greater than 0)</small>
                </div>

                <div class="info-box">
                    <h4>📌 Tips:</h4>
                    <ul>
                        <li>Adjust your budget based on your financial situation</li>
                        <li>Keep track of your spending against the budget</li>
                        <li>You can update it anytime</li>
                    </ul>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        ✓ Update Budget
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">← Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
