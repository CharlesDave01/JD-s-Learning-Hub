<?php
session_start();

// Print session variables (for debugging)
echo '<pre>';
print_r($_SESSION);
echo '</pre>';

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the login page after logout
header('Location: Login.php');
exit();
?>
