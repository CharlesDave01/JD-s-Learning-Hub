<?php
require_once 'config.php'; // Include the config.php file to access the database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Add validation, e.g., check if the username or email is already registered
    // You can use the $mysqli database connection from config.php for this purpose

    if ($password !== $confirm_password) {
        echo "Passwords do not match. Please try again.";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Save user data (e.g., username, name, email, hashed password) to a database
        // Use the $mysqli database connection from config.php to perform database operations
        $sql = "INSERT INTO users (username, name, email, password) VALUES ('$username', '$name', '$email', '$hashed_password')";;
        if ($mysqli->query($sql)) {
            // Redirect to a success page or login page
            header("Location: math.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . $mysqli->error;
        }
    }
}
?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // You should have a database connection (configured in config.php) for user authentication
    require_once 'config.php';

    // Query the database to check if the username and password match a user
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Password is correct, user is authenticated
            // Redirect the user to the home page
            header("Location: math.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "Username not found. Please register or try a different username.";
    }
}
?>