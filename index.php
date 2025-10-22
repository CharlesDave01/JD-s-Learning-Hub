<?php

session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();


}

?>
<?php
include('includes/header.php');
include('includes/navbar.php');
?>


<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow ml-auto">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                    <img class="img-profile rounded-circle"
                         src="img/undraw_profile.svg">
                </a>
   
                <!-- Dropdown - User Information -->
                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" onclick="logoutUser()">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Logout
                    </a>
                </div>
            </li>

            <script>
            function logoutUser() {
                // Perform logout actions using JavaScript or redirect to Logout.php
                // Example using JavaScript:
                // alert('Logout button clicked. Perform logout actions here.');
                // Alternatively, you can redirect to Logout.php:
                window.location.href = 'Logout.php';
            }
            </script>

        </nav>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <?php
                // Include your config.php file
                include 'config.php';

                // Query to get the count of admin users
                $sql = "SELECT COUNT(*) as adminCount FROM users WHERE user_type = 'admin'";
                $stmt = $mysqli->prepare($sql);
                $stmt->execute();
                $stmt->bind_result($adminCount);
                $stmt->fetch();
                $stmt->close();

                // Close the database connection (Note: This is not necessary if you plan to use $mysqli elsewhere in your code)
                $mysqli->close();
                ?>

                <!-- Your HTML code with PHP embedded -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Admin:
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $adminCount; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                // Include your config.php file
                include 'config.php';

                // Query to get the count of student users
                $sql = "SELECT COUNT(*) as studentCount FROM users WHERE user_type = 'student'";
                $stmt = $mysqli->prepare($sql);
                $stmt->execute();
                $stmt->bind_result($studentCount);
                $stmt->fetch();
                $stmt->close();

                // Close the database connection (Note: This is not necessary if you plan to use $mysqli elsewhere in your code)
                $mysqli->close();
                ?>

                <!-- Your HTML code with PHP embedded -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Student:
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $studentCount; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ... -->

                <?php
                // Include your config.php file
                include 'config.php';

                // Query to get the count of teacher users
                $sql = "SELECT COUNT(*) as teacherCount FROM users WHERE user_type = 'teacher'";
                $stmt = $mysqli->prepare($sql);
                $stmt->execute();
                $stmt->bind_result($teacherCount);
                $stmt->fetch();
                $stmt->close();

                // Close the database connection (Note: This is not necessary if you plan to use $mysqli elsewhere in your code)
                $mysqli->close();
                ?>

                <!-- Your HTML code with PHP embedded -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Teachers:
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $teacherCount; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ... -->

                <!-- ... -->

                <?php
                // Include your config.php file
                include 'config.php';

                // Query to get the count of videos
                $sql = "SELECT COUNT(*) as videoCount FROM video_tb";
                $stmt = $mysqli->prepare($sql);
                $stmt->execute();
                $stmt->bind_result($videoCount);
                $stmt->fetch();
                $stmt->close();

                // Close the database connection (Note: This is not necessary if you plan to use $mysqli elsewhere in your code)
                $mysqli->close();
                ?>

                <!-- Your HTML code with PHP embedded -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Video:
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $videoCount; ?></div>
                                </div>
                                <div class="col-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ... -->
                <div class="modal fade" id="addadminprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="code.php" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Name">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter Username">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter Password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password">
                    </div>
                    <div class="form-group">
                        <label for="userType">User type</label>
                        <select name="userType" class="form-control" id="userType">
                            <option value="admin">Admin</option>
                            <option value="student">Student</option>
                            <option value="Teacher">Teacher</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="registerbtn" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Add Users
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addadminprofile">
                    Add Users Profile
                </button>
            </h6>
        </div>
    </div>
</div>
                           

                <?php
                include('includes/scripts.php');
                include('includes/footer.php');
                ?>
