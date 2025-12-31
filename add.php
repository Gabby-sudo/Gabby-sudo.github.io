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

// Check if the user has set a monthly budget and read its value
$budget_check_q = "SELECT monthly_budget FROM budgets WHERE user_id = " . intval($user_id) . " LIMIT 1";
$budget_check_r = mysqli_query($conn, $budget_check_q);
$user_budget = 0.00;
$has_budget = false;
if ($budget_check_r && mysqli_num_rows($budget_check_r) > 0) {
    $row = mysqli_fetch_assoc($budget_check_r);
    $user_budget = floatval($row['monthly_budget']);
    $has_budget = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prevent adding expenses if user hasn't set a budget
    if (!$has_budget) {
        $error = "Please set your monthly budget first before adding expenses. <a href=\"budget.php\">Set Budget</a>";
    } else {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $amount = floatval($_POST['amount']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    
    // Check if budget is exhausted
    $spent_q = "SELECT SUM(amount) as total FROM expenses WHERE user_id = $user_id";
    $spent_r = mysqli_query($conn, $spent_q);
    $spent_row = mysqli_fetch_assoc($spent_r);
    $total_spent = $spent_row['total'] ? floatval($spent_row['total']) : 0;

    if (empty($title)) {
        $error = "Title is required!";
    } 
    elseif ($amount <= 0) {
        $error = "Amount must be greater than zero!";
    }
    elseif (empty($date)) {
        $error = "Date is required!";
    }
    elseif ($total_spent >= $user_budget) {
        $error = "Cannot add expense: Your budget of GH₵ " . number_format($user_budget, 2) . " has been exhausted!";
    }
    else {
        // Include the user's current monthly budget in the expense record
        $insert_query = "INSERT INTO expenses (user_id, title, category, amount, date, monthly_budget) 
                VALUES ($user_id, '$title', '$category', $amount, '$date', $user_budget)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Expense added successfully!";
            header("refresh:2;url=dashboard.php");
        } else {
            $error = "Failed to add expense: " . mysqli_error($conn);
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
    <title>Add Expense - Varsity Expenses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 10px;
            position: relative;
            overflow-x: hidden;
        }

        .bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            opacity: 0.3;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-section h1 {
            color: #2563eb;
            margin: 0;
            font-size: 1.6em;
            flex: 1;
            min-width: 150px;
        }

        .header-section a {
            padding: 10px 15px;
            background: #6b7280;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .header-section a:hover {
            background: #4b5563;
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

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #2563eb;
        }

        .card h3 {
            color: #2563eb;
            margin-top: 0;
            font-size: 1.2em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1em;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #6b7280;
            font-size: 0.85em;
        }

        .btn {
            width: 100%;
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
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .tips-card {
            margin-top: 20px;
            background: #eff6ff;
            border-left-color: #2563eb;
        }

        .tips-card ul {
            color: #374151;
            line-height: 1.8;
            padding-left: 20px;
            margin: 10px 0;
        }

        .tips-card li {
            margin-bottom: 8px;
            font-size: 0.95em;
        }

        /* Mobile Responsiveness */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .header-section {
                flex-direction: column;
                align-items: stretch;
            }

            .header-section h1 {
                font-size: 1.3em;
                min-width: auto;
            }

            .header-section a {
                width: 100%;
                text-align: center;
            }

            .form-group input,
            .form-group select {
                padding: 11px 12px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .container {
                padding: 12px;
                border-radius: 8px;
            }

            .header-section h1 {
                font-size: 1.2em;
            }

            .card {
                padding: 15px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-group label {
                font-size: 0.9em;
            }

            .form-group input,
            .form-group select {
                padding: 10px;
                font-size: 16px;
                border-radius: 6px;
            }

            .form-group small {
                font-size: 0.8em;
            }

            .btn {
                padding: 11px;
                font-size: 0.95em;
            }

            .tips-card h3 {
                font-size: 1.1em;
            }

            .tips-card ul {
                padding-left: 18px;
            }

            .tips-card li {
                font-size: 0.9em;
                margin-bottom: 6px;
            }
        }

        @media (max-width: 320px) {
            .container {
                padding: 10px;
            }

            .header-section h1 {
                font-size: 1.1em;
            }

            .form-group input,
            .form-group select {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="coll.mp4" type="video/mp4">
    </video>

    <div class="container">
        <div class="header-section">
            <h1>➕ Add New Expense</h1>
            <a href="dashboard.php" class="btn-secondary">← Back to Dashboard</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert-message alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert-message alert-success">
                <?php echo htmlspecialchars($success); ?>
                <br><small>Redirecting to dashboard...</small>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <?php if (!$has_budget): ?>
                <div class="alert-message alert-error">
                    Please set your monthly budget before adding expenses. 
                    <a href="set.php" style="color:#083344; font-weight:700; text-decoration:underline;">Set Budget Now</a>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">Expense Title *</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               placeholder="e.g., Lunch at cafeteria"
                               required>
                        <small>Describe what you spent money on</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">-- Select Category --</option>
                            <option value="Food">🍔 Food</option>
                            <option value="Transport">🚗 Transport</option>
                            <option value="Books">📚 Books</option>
                            <option value="Entertainment">🎮 Entertainment</option>
                            <option value="Accommodation">🏠 Accommodation</option>
                            <option value="Other">📦 Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">Amount (GH₵) *</label>
                        <input type="number" 
                               id="amount" 
                               name="amount" 
                               step="0.01" 
                               min="0.01"
                               placeholder="0.00"
                               required>
                        <small>Enter the amount in Ghana Cedis</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date *</label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="<?php echo date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>"
                               required>
                        <small>When did this expense occur?</small>
                    </div>
                    
                    <button type="submit" class="btn">Save Expense</button>
                </form>
            <?php endif; ?>
        </div>
        
        <div class="card tips-card">
            <h3>💡 Quick Tips</h3>
            <ul>
                <li>Be specific with your expense titles for better tracking</li>
                <li>Choose the correct category to see accurate spending patterns</li>
                <li>Record expenses as soon as they happen to avoid forgetting</li>
                <li>Your budget limit is GH₵ 1000 per month</li>
            </ul>
        </div>
    </div>
</body>
</html>