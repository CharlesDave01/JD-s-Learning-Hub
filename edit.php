<?php
include('includes/header.php');
include('includes/navbar.php');

?>

<?php
include('config.php');

if (isset($_POST['edit_btn'])) {
    $user_id = $_POST['edit_id'];

    $query = "SELECT * FROM users WHERE user_id=?";
    
    // Use prepared statement to prevent SQL injection
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $user_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $username = $row['username'];
            $email = $row['email'];
            $password = $row['password'];
            $user_type = $row['user_type'];
            
            // Your HTML/PHP form for editing goes here
?>
            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">EDIT <?php echo $name ?>'s Profile</h6>
                    </div>
                    <div class="card-body">
                        <form action="update_user.php" method="POST">
                            <input type="hidden" name="edit_id" value="<?php echo $user_id; ?>">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="edit_name" value="<?php echo $name; ?>" class="form-control" placeholder="Enter Name">
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="edit_username" value="<?php echo $username; ?>" class="form-control" placeholder="Enter Username">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="edit_email" value="<?php echo $email; ?>" class="form-control" placeholder="Enter Email">
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="edit_password" value="<?php echo $password; ?>" class="form-control" placeholder="Enter Password">
                            </div>
                            <div class="form-group">
                                <label for="userType">User type</label>
                                <select name="edit_userType" class="form-control" id="userType">
                                    <option value="admin" <?php if ($user_type == 'admin') echo 'selected'; ?>>Admin</option>
                                    <option value="student" <?php if ($user_type == 'student') echo 'selected'; ?>>Student</option>
                                    <option value="Teacher" <?php if ($user_type == 'Teacher') echo 'selected'; ?>>Teacher</option>
                                </select>
                            </div>
                            <a href="javascript:history.go(-1);" class="btn btn-danger">CANCEL</a>
                            <button type="submit" name="updatebtn" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
<?php
        } else {
            echo "User not found";
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close(); // Close the prepared statement
}

// Close the database connection
$mysqli->close();
?>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>
