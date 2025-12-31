<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$current_hour = date('H');

if ($current_hour < 12) {
    $greeting = "Good Morning";
} elseif ($current_hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

$total_query = "SELECT SUM(amount) as total FROM expenses WHERE user_id = $user_id";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_spent = $total_row['total'] ? $total_row['total'] : 0;

// Get user's budget from database
$budget_query = "SELECT monthly_budget FROM budgets WHERE user_id = $user_id";
$budget_result = mysqli_query($conn, $budget_query);
$budget_row = mysqli_fetch_assoc($budget_result);
$monthly_budget = $budget_row ? $budget_row['monthly_budget'] : 0; // Default to 0.00 if no budget set
$remaining_budget = $monthly_budget - $total_spent;

$alert_class = ($monthly_budget > 0 && $total_spent >= ($monthly_budget * 0.9)) ? 'alert' : '';

$categories = ['Food', 'Transport', 'Books', 'Entertainment', 'Accommodation', 'Other'];
$category_data = [];

foreach ($categories as $category) {
    $cat_query = "SELECT SUM(amount) as total 
                  FROM expenses 
                  WHERE user_id = $user_id AND category = '$category'";
    $cat_result = mysqli_query($conn, $cat_query);
    $cat_row = mysqli_fetch_assoc($cat_result);
    
    $category_data[$category] = $cat_row['total'] ? $cat_row['total'] : 0;
}

$max_amount = max($category_data);
if ($max_amount == 0) $max_amount = 1;

$expenses_query = "SELECT * FROM expenses 
                   WHERE user_id = $user_id 
                   ORDER BY date DESC";
$expenses_result = mysqli_query($conn, $expenses_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Varsity Expenses</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .dashboard-header h1 {
            color: #5a25ebff;
            margin: 0;
            font-size: 1.8em;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-links .btn {
            padding: 10px 15px;
            font-size: 0.9em;
            white-space: nowrap;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #2563eb;
        }

        .card h2 {
            color: #2563eb;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.3em;
        }

        .card h3 {
            color: #6b7280;
            font-size: 0.85em;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            font-weight: 600;
        }

        .card .value {
            font-size: 1.8em;
            color: #2563eb;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .card.alert {
            border-left-color: #dc2626;
            background: #fef2f2;
        }

        .card.alert .value {
            color: #dc2626;
        }

        .category-item {
            margin-bottom: 18px;
        }

        .category-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-weight: 600;
            color: #030811;
            font-size: 0.95em;
        }

        .progress-track {
            background: #e5e7eb;
            border-radius: 5px;
            overflow: hidden;
            height: 25px;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            display: flex;
            align-items: center;
            padding-left: 8px;
            color: white;
            font-weight: bold;
            font-size: 0.8em;
            min-width: 30px;
        }

        .greeting {
            color: #4b5563;
            margin: 5px 0 0 0;
            font-size: 1.1em;
        }

        /* Table Responsive - Desktop */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table thead {
            background: #f3f4f6;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            font-size: 0.9em;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.95em;
        }

        table tr:hover {
            background: #f9fafb;
        }

        .expense-card {
            display: none;
            background: white;
            border-left: 4px solid #2563eb;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .expense-card-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9em;
        }

        .expense-card-label {
            font-weight: 600;
            color: #6b7280;
            min-width: 70px;
        }

        .expense-card-value {
            color: #030811;
            text-align: right;
        }

        .expense-card-actions {
            display: flex;
            gap: 6px;
            margin-top: 10px;
        }

        .expense-card-actions a {
            flex: 1;
            padding: 8px 10px;
            text-align: center;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85em;
            font-weight: 600;
            cursor: pointer;
        }

        .btn {
            padding: 10px 15px;
            background: #eb2595ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6b7280;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-info {
            background: #0891b2;
        }

        .btn-info:hover {
            background: #0e7490;
        }

        .btn-danger {
            background: #dc2626;
            padding: 6px 12px;
            font-size: 0.85em;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .dashboard-header h1 {
                font-size: 1.5em;
            }

            .nav-links {
                width: 100%;
            }

            .nav-links .btn {
                flex: 1;
                text-align: center;
                min-width: 120px;
            }

            .cards-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 12px;
            }

            .card .value {
                font-size: 1.5em;
            }

            .card h3 {
                font-size: 0.75em;
            }
        }

        @media (max-width: 768px) {
            /* Hide desktop table, show mobile cards */
            table {
                display: none;
            }

            .expense-card {
                display: block;
            }

            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 12px;
                border-radius: 8px;
            }

            body {
                padding: 8px;
            }

            .dashboard-header h1 {
                font-size: 1.3em;
            }

            .greeting {
                font-size: 0.95em;
            }

            .nav-links {
                flex-direction: column;
                gap: 8px;
            }

            .nav-links .btn {
                width: 100%;
                padding: 12px 10px;
                font-size: 0.85em;
            }

            .cards-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .card {
                padding: 15px;
            }

            .card h2 {
                font-size: 1.1em;
                margin-bottom: 12px;
            }

            .card h3 {
                font-size: 0.7em;
            }

            .card .value {
                font-size: 1.3em;
            }

            .expense-card {
                display: block;
                border-left-width: 3px;
            }

            .expense-card-actions a {
                padding: 10px 8px;
                font-size: 0.75em;
            }

            .category-label {
                font-size: 0.85em;
            }

            .progress-bar {
                font-size: 0.7em;
            }
        }

        @media (max-width: 320px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }

            .card .value {
                font-size: 1.2em;
            }

            table {
                font-size: 0.8em;
            }

            table th, table td {
                padding: 6px;
            }
        }
    </style>
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="jo.mp4" type="video/mp4">
    </video>

    <div class="container">
        <div class="dashboard-header">
            <div>
                <h1>Varsity Expenses Tracker</h1>
                <p class="greeting"><?php echo $greeting; ?>, <?php echo $user_name; ?>! 👋</p>
            </div>
            <div class="nav-links">
                <a href="add.php" class="btn">+ Add Expense</a>
                <a href="update.php" class="btn btn-info">💰 Budget</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
        
        <div class="cards-grid">
            <div class="card <?php echo $alert_class; ?>">
                <h3>Total Spent</h3>
                <div class="value">GH₵ <?php echo number_format($total_spent, 2); ?></div>
            <?php if ($monthly_budget > 0 && $total_spent >= ($monthly_budget / 2)): ?>
                <small style="color: #dc2626; font-weight: bold;">⚠️ You have spent 50% or more of your budget!</small>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <h3>Monthly Budget</h3>
                <div class="value">GH₵ <?php echo number_format($monthly_budget, 2); ?></div>
            </div>
            
            <div class="card">
                <h3>Remaining Budget</h3>
                <div class="value" style="color: <?php echo ($remaining_budget < 0) ? '#dc2626' : '#10b981'; ?>">
                    GH₵ <?php echo number_format($remaining_budget, 2); ?>
                </div>
            </div>
            
            <div class="card">
                <h3>Total Expenses</h3>
                <div class="value"><?php echo mysqli_num_rows($expenses_result); ?></div>
            </div>
        </div>
        
        <div class="card">
            <h2>📊 Spending by Category</h2>
            
            <?php if ($total_spent == 0): ?>
                <p style="text-align: center; color: #6b7280; padding: 20px;">
                    No expenses recorded yet. Click "Add Expense" to get started!
                </p>
            <?php else: ?>
                <?php foreach ($category_data as $category => $amount): ?>
                    <?php if ($amount > 0): ?>
                        <div class="category-item">
                            <div class="category-label">
                                <span><?php echo $category; ?></span>
                                <span>GH₵ <?php echo number_format($amount, 2); ?></span>
                            </div>
                            <div class="progress-track">
                                <?php $percentage = ($amount / $max_amount) * 100; ?>
                                <div class="progress-bar" style="width: <?php echo $percentage; ?>%;">
                                    <?php echo round($percentage); ?>%
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="card" style="margin-top: 30px;">
            <h2>📝 Recent Expenses</h2>
            
            <?php if (mysqli_num_rows($expenses_result) == 0): ?>
                <p style="text-align: center; color: #6b7280; padding: 20px;">
                    No expenses to display.
                </p>
            <?php else: ?>
                <!-- Desktop Table View -->
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        mysqli_data_seek($expenses_result, 0);
                        while ($expense = mysqli_fetch_assoc($expenses_result)): 
                        ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($expense['date'])); ?></td>
                                <td><?php echo htmlspecialchars($expense['title']); ?></td>
                                <td>
                                    <span style="background: #eff6ff; padding: 5px 10px; border-radius: 5px; color: #2563eb;">
                                        <?php echo $expense['category']; ?>
                                    </span>
                                </td>
                                <td>
                                    <strong>GH₵ <?php echo number_format($expense['amount'], 2); ?></strong>
                                </td>
                                <td>
                                    <a href="Edit.php?id=<?php echo (int)$expense['id']; ?>" 
                                       class="btn btn-secondary"
                                       style="margin-right:8px;">
                                        Edit
                                    </a>
                                    <a href="delete.php?id=<?php echo $expense['id']; ?>" 
                                       class="btn btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this expense?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- Mobile Card View -->
                <?php 
                mysqli_data_seek($expenses_result, 0);
                while ($expense = mysqli_fetch_assoc($expenses_result)): 
                ?>
                    <div class="expense-card">
                        <div class="expense-card-row">
                            <span class="expense-card-label">Date:</span>
                            <span class="expense-card-value"><?php echo date('M d, Y', strtotime($expense['date'])); ?></span>
                        </div>
                        <div class="expense-card-row">
                            <span class="expense-card-label">Title:</span>
                            <span class="expense-card-value"><?php echo htmlspecialchars($expense['title']); ?></span>
                        </div>
                        <div class="expense-card-row">
                            <span class="expense-card-label">Category:</span>
                            <span class="expense-card-value">
                                <span style="background: #eff6ff; padding: 3px 8px; border-radius: 4px; color: #2563eb; font-size: 0.85em;">
                                    <?php echo $expense['category']; ?>
                                </span>
                            </span>
                        </div>
                        <div class="expense-card-row">
                            <span class="expense-card-label">Amount:</span>
                            <span class="expense-card-value" style="font-weight: bold; color: #2563eb;">GH₵ <?php echo number_format($expense['amount'], 2); ?></span>
                        </div>
                        <div class="expense-card-actions">
                            <a href="Edit.php?id=<?php echo (int)$expense['id']; ?>" 
                               style="background: #3b82f6; color: white;">
                                ✎ Edit
                            </a>
                            <a href="delete.php?id=<?php echo $expense['id']; ?>" 
                               style="background: #ef4444; color: white;"
                               onclick="return confirm('Are you sure you want to delete this expense?');">
                                🗑 Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px; color: #6b7280;">
            <small>© 2025 Varsity Expenses Tracker | Level 300 IT Project</small>
        </div>
    </div>
</body>
</html>