<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

$allowed_categories = ['Food','Transport','Books','Entertainment','Accommodation','Other'];

// Get expense id from GET or POST
$expense_id = null;
if (isset($_GET['id'])) {
    $expense_id = intval($_GET['id']);
} elseif (isset($_POST['id'])) {
    $expense_id = intval($_POST['id']);
}

if (!$expense_id) {
    $error = 'Invalid expense id.';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $amount = $_POST['amount'] ?? '';
    $date = $_POST['date'] ?? '';

    if ($title === '' ) {
        $error = 'Title is required.';
    } elseif (!in_array($category, $allowed_categories)) {
        $error = 'Please select a valid category.';
    } elseif (!is_numeric($amount) || floatval($amount) <= 0) {
        $error = 'Please enter a valid amount greater than zero.';
    } elseif ($date === '') {
        $error = 'Date is required.';
    } else {
        // Update using prepared statement
        $stmt = mysqli_prepare($conn, "UPDATE expenses SET title = ?, category = ?, amount = ?, date = ? WHERE id = ? AND user_id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssdsii', $title, $category, $amount, $date, $expense_id, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Expense updated successfully! Redirecting...';
                header("Refresh:2; url=dashboard.php");
            } else {
                $error = 'Failed to update expense.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Failed to prepare update statement.';
        }
    }
}

// Fetch expense data for display if not posting or if there was an error
$expense = null;
if ($expense_id && (!$success)) {
    $stmt = mysqli_prepare($conn, "SELECT id, title, category, amount, date FROM expenses WHERE id = ? AND user_id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ii', $expense_id, $user_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && mysqli_num_rows($res) === 1) {
            $expense = mysqli_fetch_assoc($res);
        } else {
            if (!$success) $error = $error ?: 'Expense not found or you do not have permission to edit it.';
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = 'Failed to prepare fetch statement.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense - Varsity Expenses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); padding: 12px; }
        .card { max-width: 520px; margin: 28px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        h1 { color: #2563eb; margin: 0 0 12px 0; }
        .form-group { margin-bottom: 14px; }
        label { display:block; margin-bottom:6px; font-weight:600; color:#374151; }
        input[type="text"], input[type="number"], input[type="date"], select { width:100%; padding:10px 12px; border:1px solid #e5e7eb; border-radius:8px; font-size:1em; }
        .btn { padding:12px; background:#2563eb; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
        .btn-secondary { background:#6b7280; }
        .alert-error { background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:12px; }
        .alert-success { background:#dcfce7; color:#166534; padding:10px; border-radius:8px; margin-bottom:12px; }
        .top-actions { display:flex; gap:8px; align-items:center; margin-bottom:12px; }
        @media (max-width:480px){ .card{ margin:16px 12px; padding:16px; } }
    </style>
</head>
<body>
    <video class="bg-video" autoplay muted loop playsinline>
        <source src="jojo.mp4" type="video/mp4">
    </video>
    <div class="card">
        <div class="top-actions">
            <a href="dashboard.php" class="btn btn-secondary">← Back</a>
            <h1 style="margin-left:8px;">Edit Expense</h1>
        </div>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($expense): ?>
            <form method="POST" action="Edit.php">
                <input type="hidden" name="id" value="<?php echo (int)$expense['id']; ?>">

                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($expense['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <?php foreach ($allowed_categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo ($expense['category']==$cat)?'selected':''; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="amount">Amount (GH₵)</label>
                    <input type="number" step="0.01" min="0.01" id="amount" name="amount" value="<?php echo htmlspecialchars(number_format($expense['amount'],2,'.','')); ?>" required>
                </div>

                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($expense['date']); ?>" required>
                </div>

                <div style="display:flex;gap:10px;align-items:center;">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>