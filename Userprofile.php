<?php
// Add error reporting for debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session to access user information
session_start(); // Only call session_start() once at the beginning of the script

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

// Fetch quiz scores for the user
$quizScores = [];
$quizScoreQuery = "SELECT video_id, score FROM quiz_scores WHERE user_id = ?";
$quizScoreStmt = $mysqli->prepare($quizScoreQuery);
$quizScoreStmt->bind_param("i", $user_id);
$quizScoreStmt->execute();
$quizScoreResult = $quizScoreStmt->get_result();

while ($row = $quizScoreResult->fetch_assoc()) {
    $quizScores[$row['video_id']] = $row['score'];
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
    <title>User Profile</title>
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
    </style>
</head>

<body>

    <header>

    </header>

    <div class="profile-container">
        <h2>User Profile</h2>
        <p><strong>Username:</strong> <?php echo $username; ?></p>
        <p><strong>Email:</strong> <?php echo $email; ?></p>

        <h3>Quiz Scores:</h3>
        <ul>
            <?php foreach ($quizScores as $videoId => $score) : ?>
                <li>Video ID: <?php echo $videoId; ?> - Score: <?php echo $score; ?></li>
            <?php endforeach; ?>
        </ul>

        <a href="editProfile.php">Edit Profile</a>
        <a href="changePassword.php">Change Password</a>
    </div>



</body>

</html>
