<?php
session_start();

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to the appropriate page based on user type
    $redirectUrl = 'userIndex.php';

    if ($_SESSION['user_type'] === 'admin') {
        $redirectUrl = 'Index.php';
    } elseif ($_SESSION['user_type'] === 'Teacher') {
        $redirectUrl = 'TeacherIndex.php';
    }

    header('Location: ' . $redirectUrl);
    exit();
}

$error = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Include config.php at the beginning to ensure it's available
    require_once 'config.php';

    $email = $_POST["email"];
    $password = $_POST["pass"];

    $stmt = $mysqli->prepare("SELECT user_id, email, password, user_type, status FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $user['password'])) {

            // Check the user's status
            if ($user['status'] === 'active') {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_type'] = $user['user_type'];

                $redirectUrl = 'userIndex.php';

                if ($_SESSION['user_type'] === "admin") {
                    $redirectUrl = 'Index.php';
                } else if ($_SESSION['user_type'] === "Teacher") {
                    $redirectUrl = 'TeacherIndex.php';
                }

                // Regenerate session ID to prevent session fixation
                session_regenerate_id();

                header('Location: ' . $redirectUrl);
                exit();
            } else {
                $error = "Your account is inactive. Please contact the administrator.";
            }
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }

    // Close the prepared statement
    $stmt->close();

    // Close the database connection
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
     <!-- Add your meta tags, CSS links, etc. -->
     <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Improved caching prevention script -->
    <script>
        // Disable caching on the login page
        window.onload = function () {
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1);
            };
        };
    </script>
</head>

<body>
    <section class="form-container">
        <?php
        if ($error !== "") {
            echo '<p class="error">' . $error . '</p>';
        }

        // Display success message if set
        if (isset($_SESSION['success_message'])) {
            echo '<p class="success">' . $_SESSION['success_message'] . '</p>';
            unset($_SESSION['success_message']); // Clear the success message
        }
        ?>
        <form action="login.php" method="post" enctype="multipart/form-data">
            <h3>Login Now</h3>
            <input type="email" required placeholder="Enter your email" class="box" name="email">
            <input type="password" required placeholder="Enter your password" class="box" name="pass">
            <p>Don't have an account? <a href="SignUp.php">Register now</a></p>
            <input type="submit" value="Login Now" class="btn" name="submit">
        </form>
    </section>
</body>

</html>
