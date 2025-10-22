<?php
// Start the session
session_start();

// Check if the user is not logged in or doesn't have the necessary permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    // Redirect to the unauthorized access page
    header('Location: unauthorized.php');
    exit();
}

// If the user has the necessary permissions, you can include the authorized content below

// Include your header, navbar, and other common elements
include('includes/header.php');
include('includes/navbar.php');

?>

<!-- Your HTML content for authorized users goes here -->

<?php
// Include your scripts and footer
include('includes/scripts.php');
include('includes/footer.php');
?>
