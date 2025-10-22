<?php
// Include the config.php file if not included already
include("config.php");

// Check if the video_id and questionsLimit are provided
if (isset($_GET['videoId']) && isset($_GET['questionsLimit'])) {
    $videoId = $_GET['videoId'];
    $questionsLimit = $_GET['questionsLimit'];

    // Fetch correct answers for the given video and limit
    $fetchCorrectAnswersQuery = "SELECT correct_option FROM quiz_tb WHERE video_id = ? LIMIT ?";
    $fetchCorrectAnswersStmt = $mysqli->prepare($fetchCorrectAnswersQuery);

    if ($fetchCorrectAnswersStmt) {
        $fetchCorrectAnswersStmt->bind_param("ii", $videoId, $questionsLimit);
        $fetchCorrectAnswersStmt->execute();

        if ($fetchCorrectAnswersStmt->error) {
            echo "Error in executing the query: " . $fetchCorrectAnswersStmt->error;
            exit;
        }

        $correctAnswersResult = $fetchCorrectAnswersStmt->get_result();

        if ($correctAnswersResult) {
            $correctAnswers = [];

            // Store correct answers in an array
            while ($row = $correctAnswersResult->fetch_assoc()) {
                $correctAnswers[] = $row['correct_option'];
            }

            // Encode and send the correct answers as JSON
            echo json_encode($correctAnswers);
        } else {
            echo "Error in fetching the result: " . $mysqli->error;
        }
    } else {
        echo "Error in preparing the statement: " . $mysqli->error;
    }
} else {
    echo "Invalid parameters";
}
?>


?>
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
