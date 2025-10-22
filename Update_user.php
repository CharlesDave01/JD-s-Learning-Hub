<?php
include('config.php');

if (isset($_POST['updatebtn'])) {
    $edit_id = $_POST['edit_id'];
    $edit_name = $_POST['edit_name'];
    $edit_username = $_POST['edit_username'];
    $edit_email = $_POST['edit_email'];
    $edit_password = $_POST['edit_password'];
    $edit_user_type = $_POST['edit_userType'];

    // Update the user in the 'users' table using prepared statement
    $query = "UPDATE users SET name=?, username=?, email=?, password=?, user_type=? WHERE user_id=?";
    
    // Use prepared statement to prevent SQL injection
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssssi', $edit_name, $edit_username, $edit_email, $edit_password, $edit_user_type, $edit_id);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: ViewUsers.php"); // Redirect to the user list page or wherever you want
        exit();
    } else {
        echo "Error updating user: " . $stmt->error;
    }

    $stmt->close(); // Close the prepared statement
}

// Close the database connection
mysqli_close($mysqli);
?>
