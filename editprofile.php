<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();
}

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
    $email = $userRow['email'];
    // You may add more fields as needed
} else {
    // Handle the case when user information is not found
    echo "Error: User not found";
    exit();
}

// Handle form submission for updating user profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newUsername = $_POST["new_username"];
    $newEmail = $_POST["new_email"];

    // Validate the email format
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format. Please enter a valid email address.";
        exit(); // Stop further execution if email format is invalid
    }

    // Update user information in the database
    $updateQuery = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
    $updateStmt = $mysqli->prepare($updateQuery);
    $updateStmt->bind_param("ssi", $newUsername, $newEmail, $user_id);
    $updateResult = $updateStmt->execute();

    // Check if the update was successful
    if ($updateResult) {
        // Update session data with the new information
        $_SESSION['username'] = $newUsername;
        $_SESSION['email'] = $newEmail;

        echo "Profile updated successfully!";
    } else {
        echo "Error updating profile: " . $mysqli->error;
    }

    // Close the prepared statement
    $updateStmt->close();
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
    <title>Edit Profile</title>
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

        .profile-container {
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

        .profile-container h2 {
            color: #333; /* Dark text color */
            margin-bottom: 20px;
            text-align: center;
        }

        .profile-container p {
            color: #555; /* Grey text color */
            line-height: 1.6;
            margin-bottom: 15px;
            text-align: center;
        }
        .profile-container input[type="submit"] {
            background-color: #333; /* Dark grey background */
            color: #fff; /* White text color */
            padding: 10px 20px;
            border: none;
            border-radius: 5px; /* Rounded corners */
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .profile-container input[type="text"],
        .profile-container input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc; /* Light grey border */
            border-radius: 5px; /* Rounded corners */
            box-sizing: border-box; /* Include padding and border in width calculation */
        }
        .profile-container a {
            background-color: #333; /* Dark grey background */
            color: #fff; /* White text color */
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 15px 30px;
            border-radius: 5px; /* Rounded corners */
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .profile-container a:hover {
            background-color: #555; /* Darker grey background on hover */
        }
        .success-message {
            color: #4CAF50; /* Green text color */
        }

        .error-message {
            color: #FF0000; /* Red text color */
        }
        .message-container {
            text-align: center;
            margin-top: 20px;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>

<body>

    <header>
        <!-- Your existing header code -->
    </header>

    <div class="profile-container">
        <h2>Edit Profile</h2>
        <form method="post" action="">
            <label for="new_username">New Username:</label>
            <input type="text" id="new_username" name="new_username" value="<?php echo $username; ?>" required>
            <br>
            <label for="new_email">New Email:</label>
            <input type="email" id="new_email" name="new_email" value="<?php echo $email; ?>" required>
            <br>
            <input type="submit" value="Update Profile">
        </form>
        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if ($updateResult) {
                echo "<div class='message-container success-message'>Profile updated successfully!</div>";
            } else {
                echo "<div class='message-container error-message'>Error updating profile: " . $mysqli->error . "</div>";
            }
        }
        ?>
    </div>

    <!-- Your existing PHP and JavaScript code -->

</body>

</html>
