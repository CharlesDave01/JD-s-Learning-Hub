<?php
include('config.php');

// Check if the form is submitted for user registration
if (isset($_POST['registerbtn'])) {
    // Retrieve form data
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $user_Type = $_POST['userType'];

    // Validate and sanitize the data (you should enhance this based on your requirements)

    // Hash the password before storing it
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into the users table using a prepared statement
    $query = "INSERT INTO users (name, username, email, password, user_type, status) VALUES (?, ?, ?, ?, ?, 'active')";
    
    // Use a prepared statement to prevent SQL injection
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssss', $name, $username, $email, $hashedPassword, $user_Type);

    // Execute the query
    if ($stmt->execute()) {
        $stmt->close(); // Close the prepared statement
        header('Location: ViewUsers.php');
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
} elseif (isset($_POST['delete_btn'])) {
    // Check if the form is submitted for user deletion
    $delete_id = $_POST['delete_id'];

    $delete_query = "DELETE FROM `users` WHERE `user_id` = ?";
    
    $delete_stmt = $mysqli->prepare($delete_query);

    $delete_stmt->bind_param("i", $delete_id);

    if ($delete_stmt->execute()) {
        $delete_stmt->close();
        header("Location: ViewUsers.php");
        exit(); // Added exit to prevent further execution
    } else {
        echo "Error: " . $delete_stmt->error;
    }
} elseif (isset($_POST['status_btn'])) {
    // Check if the form is submitted for changing user status
    $status_id = $_POST['status_id'];

    // Fetch the current status from the database
    $query = "SELECT status FROM users WHERE user_id = ?";
    $status_stmt = $mysqli->prepare($query);
    $status_stmt->bind_param("i", $status_id);
    $status_stmt->execute();
    $status_result = $status_stmt->get_result();

    if ($status_result->num_rows > 0) {
        $row = $status_result->fetch_assoc();
        $current_status = $row['status'];

        // Toggle the status
        $new_status = ($current_status == 'active') ? 'inactive' : 'active';

        // Update the status in the database
        $update_query = "UPDATE users SET status = ? WHERE user_id = ?";
        $update_stmt = $mysqli->prepare($update_query);
        $update_stmt->bind_param("si", $new_status, $status_id);

        if ($update_stmt->execute()) {
            $update_stmt->close();
            header("Location: ViewUsers.php");
            exit();
        } else {
            echo "Error: " . $update_stmt->error;
        }
    } else {
        echo "Error: User not found.";
    }

    $status_stmt->close();
}

// Close the database connection
$mysqli->close();
?>
