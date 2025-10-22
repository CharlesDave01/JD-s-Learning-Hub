<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include('inc2/header.php');
include('inc2/navbar.php');

session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'repository_db',
];

$mysqli = new mysqli($config['host'], $config['username'], $config['password'], $config['database']);

$query = "SELECT * FROM users";

// If the logged-in user is a teacher, exclude other admin and teacher users
if ($_SESSION['user_type'] === 'Teacher') {
    $query .= " WHERE user_type NOT IN ('admin', 'Teacher')";
}

$select_stmt = $mysqli->prepare($query);
$select_stmt->execute();
$result = $select_stmt->get_result();
?>

<!-- Your table displaying code -->
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>User Type</th>
                    <th>Status</th>
                    <th>EDIT</th>
                    <th>DELETE</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['user_id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['username'] . "</td>";
                        echo "<td>" . $row['password'] . "</td>";
                        echo "<td>" . $row['user_type'] . "</td>";
                        echo "<td>";

                        // Toggle status button
                        echo "<form action='code.php' method='post'>";
                        echo "<input type='hidden' name='status_id' value='" . $row['user_id'] . "'>";
                        echo "<button type='submit' name='status_btn' class='btn btn-" . ($row['status'] == 'active' ? 'success' : 'danger') . "'>" . ucfirst($row['status']) . "</button>";
                        echo "</form>";

                        echo "</td>";
                        echo "<td>
                                <form action='edit.php' method='post'>
                                    <input type='hidden' name='edit_id' value='" . $row['user_id'] . "'>
                                    <button type='submit' name='edit_btn' class='btn btn-success'>EDIT</button>
                                </form>
                              </td>";
                        echo "<td>
                                <form action='code.php' method='post'>
                                    <input type='hidden' name='delete_id' value='" . $row['user_id'] . "'>
                                    <button type='submit' name='delete_btn' class='btn btn-danger'>DELETE</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                    $result->free();
                } else {
                    echo "Error: " . $mysqli->error;
                }

                $select_stmt->close();  // Close the prepared statement
                $mysqli->close();
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include('inc2/scripts.php');
include('inc2/footer.php');
?>
