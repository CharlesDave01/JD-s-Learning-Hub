<?php
// Add error reporting for debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session to access user information
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if not logged in
    header("Location: Login.php");
    exit();
}

include("config.php");

$user_id = $_SESSION['user_id'];

// Fetch user information from the database based on the user_id
$userQuery = "SELECT * FROM users WHERE user_id = ?";
$userStmt = $mysqli->prepare($userQuery);
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userRow = $userResult->fetch_assoc()) {
    $username = $userRow['username'];
    // You may add more fields as needed
} else {
    // Handle the case when user information is not found
    echo "Error: User not found";
    exit();
}

// Handle form submission for changing the password
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmNewPassword = $_POST['confirm_new_password'];

    // Check if the current password matches the one in the database
    if (password_verify($currentPassword, $userRow['password'])) {
        // Check if the new password and confirm password match
        if ($newPassword === $confirmNewPassword) {
            // Update user password in the database
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updatePasswordQuery = "UPDATE users SET password = ? WHERE user_id = ?";
            $updatePasswordStmt = $mysqli->prepare($updatePasswordQuery);
            $updatePasswordStmt->bind_param("si", $hashedPassword, $user_id);
            $updatePasswordResult = $updatePasswordStmt->execute();

            // Check if the password update was successful
            if ($updatePasswordResult) {
                echo "Password updated successfully!";
            } else {
                echo "Error updating password: " . $mysqli->error;
            }

            // Close the prepared statement
            $updatePasswordStmt->close();
        } else {
            echo "New password and confirm password do not match.";
        }
    } else {
        echo "Incorrect current password.";
    }
}

// Close the database connection
$userStmt->close();
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <!-- Add your CSS styling here -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4; /* Light grey background */
        }

        header {
            background-color: #333; /* Dark grey background */
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            z-index: 1000;
        }

        .change-password-container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            max-width: 600px;
            padding: 40px;
            background-color: #fff; /* White background */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1); /* Shadow effect */
        }

        .change-password-container h2 {
            color: #333; /* Dark text color */
            margin-bottom: 20px;
            text-align: center;
        }

        .change-password-container form {
            text-align: center;
        }

        .change-password-container label {
            display: block;
            margin-bottom: 10px;
            color: #555; /* Grey text color */
        }

        .change-password-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc; /* Light grey border */
            border-radius: 5px; /* Rounded corners */
            box-sizing: border-box; /* Include padding and border in width calculation */
        }

        .change-password-container input[type="submit"] {
            background-color: #333; /* Dark grey background */
            color: #fff; /* White text color */
            padding: 10px 20px;
            border: none;
            border-radius: 5px; /* Rounded corners */
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .change-password-container input[type="submit"]:hover {
            background-color: #555; /* Darker grey background on hover */
        }

        /* Centered message container */
        .message-container {
            text-align: center;
            margin-top: 20px;
        }

        .success-message {
            color: #4CAF50; /* Green text color */
        }

        .error-message {
            color: #FF0000; /* Red text color */
        }
    </style>
</head>

<body>

    <header>
        <!-- Your existing header code -->
    </header>

    <div class="change-password-container">
    <h2>Change Password</h2>
    <form method="post" action="">
        <label for="current_password">Current Password:</label>
        <input type="password" id="current_password" name="current_password" required>
        <br>
        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>
        <br>
        <label for="confirm_new_password">Confirm New Password:</label>
        <input type="password" id="confirm_new_password" name="confirm_new_password" required>
        <br>
        <input type="submit" value="Change Password">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (password_verify($currentPassword, $userRow['password'])) {
            if ($newPassword === $confirmNewPassword) {
                if ($updatePasswordResult) {
                    echo "<div class='message-container success-message'>Password updated successfully!</div>";
                } else {
                    echo "<div class='message-container error-message'>Error updating password: " . $mysqli->error . "</div>";
                }
            } else {
                echo "<div class='message-container error-message'>New password and confirm password do not match.</div>";
            }
        } else {
            echo "<div class='message-container error-message'>Incorrect current password.</div>";
        }
    }
    ?>
</div>
    <!-- Your existing PHP and JavaScript code -->

</body>

</html>
