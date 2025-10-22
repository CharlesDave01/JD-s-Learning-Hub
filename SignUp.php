<?php
require_once 'config.php';

session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();
}
// Initialize $message array
$message = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["pass"];
    $confirm_password = $_POST["cpass"];
    $userType = $_POST['userType'];

    // Add validation, e.g., check if the username or email is already registered
    // Use prepared statements to prevent SQL injection
    // Use SELECT user_id instead of SELECT id
        $stmt = $mysqli->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

    
    
    if ($stmt->num_rows > 0) {
        $message[] = "Username or email already exists. Please choose a different one.";
    } else {
        if ($password !== $confirm_password) {
            $message[] = "Passwords do not match. Please try again.";
        } else {
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Save user data to the database using prepared statements
            $stmt = $mysqli->prepare("INSERT INTO users (username, name, email, password, user_type) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $name, $email, $hashed_password, $userType);

            if ($stmt->execute()) {
                // Redirect to a success page or login page
                header("Location: login.php");
                exit();
            } else {
                $message[] = "Error: " . $stmt->error;
            }
        }
    }

    // Close the statement
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
   // Display messages
   if(!empty($message)){
      foreach($message as $msg){
         echo '
         <div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>
   
<section class="form-container">
   <form action="" method="post" enctype="multipart/form-data">
      <h3>Register Now</h3>
      <input type="text" required placeholder="Enter your username" class="box" name="username">
      <input type="text" required placeholder="Enter your name" class="box" name="name">
      <input type="email" required placeholder="Enter your email" class="box" name="email">
      <input type="password" required placeholder="Enter your password" class="box" name="pass">
      <input type="password" required placeholder="Confirm your password" class="box" name="cpass">
      <label for="userType">Select user type:</label>
      <select name="userType" id="userType" class="box">
         <option value="student">Student</option>
         <!-- Add more options as needed -->
      </select>
      <p>Already have an account? <a href="login.php">Login now</a></p>
      <input type="submit" value="Register Now" class="btn" name="submit">
   </form>
</section>

</body>
</html>
