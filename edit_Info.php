<?php
require_once 'config.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION["userID"])) {
    // User is not logged in, redirect to the login page or display an error message
    header("Location: login.php");
    exit();
}

// Get the logged-in user ID from the session
$loggedInUserID = $_SESSION["userID"];

// Fetch the user information based on the user ID
$sql = "SELECT * FROM users WHERE user_id = $loggedInUserID";
$result = mysqli_query($mysqli, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Get updated user information from the form
        $username = $_POST["username"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirm_password = $_POST["confirm_password"];
        $userType = $_POST['userType'];

        // Update the user's information in the database
        $updateSql = "UPDATE users SET
        firstName = '$firstName',
        lastName = '$lastName',
        email = '$email',
        phoneNum = '$phoneNum',
        address = '$address',
        bday = '$bday'
        WHERE user_id = $loggedInUserID";

        if ($conn->query($updateSql) === TRUE) {
            header("Location: userInfo.php");
            exit();
        } else {
            echo "Error updating user information: " . $mysqli->error;
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/editProfile.css">
</head>
<body>
    <div class="box">
        <h1>Edit Profile</h1>
        <form method="POST" action="updateProfile.php">
            <div>
                <label for="name">Name:</label>
                <br>
                <input type="text" name="Name" value="<?php echo $row["name"]; ?>">
            </div>
            <div class="gap"></div>
            <div>
                <label for="email">Email Address:</label>
                <br>
                <input type="email" name="email" value="<?php echo $row["email"]; ?>">
            </div>
            <div class="gap"></div>
            <div class="button-container">
                <button type="submit" class="edit">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>


<?php
} else {
    echo "User not found.";
}

mysqli_close($mysqli);
?>

