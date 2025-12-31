<?php
// LOGOUT SCRIPT

// Start the session
session_start();

// Destroy all session variables
session_unset();

// Destroy the session itself
session_destroy();

// Optional redirect target after logout (local path only)
$next = 'auth.php';
if (isset($_GET['next'])) {
	$next_candidate = trim($_GET['next']);
	if ($next_candidate !== '' && strpos($next_candidate, 'http') === false && strpos($next_candidate, '//') === false) {
		$next = $next_candidate;
	}
}

header('Location: ' . $next);
exit();

/*
When a user logs in via auth.php, we create session variables:
- $_SESSION['user_id']
- $_SESSION['user_name']
- $_SESSION['user_email']

These variables persist across pages, allowing the user to
stay logged in while navigating the site.

This logout script:
1. session_unset() - Clears all session variables
2. session_destroy() - Destroys the session completely
3. header() - Redirects to login page

After this, the user must log in again to access the dashboard.

*/
?>