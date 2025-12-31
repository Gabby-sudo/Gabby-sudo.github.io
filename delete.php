<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $expense_id = intval($_GET['id']);
    
    $check_query = "SELECT id FROM expenses 
                    WHERE id = $expense_id AND user_id = $user_id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) == 1) {
        $delete_query = "DELETE FROM expenses WHERE id = $expense_id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['delete_success'] = "Expense deleted successfully!";
            header('Location: dashboard.php');
            exit();
        } else {
            $_SESSION['delete_error'] = "Failed to delete expense: " . mysqli_error($conn);
            header('Location: dashboard.php');
            exit();
        }
    } else {
        $_SESSION['delete_error'] = "Invalid expense or permission denied!";
        header('Location: dashboard.php');
        exit();
    }
} else {
    $_SESSION['delete_error'] = "No expense ID specified!";
    header('Location: dashboard.php');
    exit();
}
?>