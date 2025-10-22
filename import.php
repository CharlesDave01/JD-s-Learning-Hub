<?php
include('includes/header.php');
include('includes/navbar.php');
include("config.php");

session_start();


// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();
}

if (isset($_POST['but_upload'])) {
    handleVideoUpload($mysqli);
} elseif (isset($_POST['but_edit'])) {
    handleVideoEdit($mysqli);
} elseif (isset($_GET['delete_id'])) {
    handleVideoDelete($mysqli);
}
// Function to handle video edit
function handleVideoEdit($mysqli) {
    $videoId = $_POST['video_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $tags = $_POST['tags'];

    // Update video name, description, and tags
    $updateQuery = "UPDATE video_tb SET name = ?, description = ? WHERE video_id = ?";
    $updateStmt = $mysqli->prepare($updateQuery);
    $updateStmt->bind_param("ssi", $name, $description, $videoId);

    if ($updateStmt->execute()) {
        // Delete existing tags for the video
        deleteTagsForVideo($mysqli, $videoId);

        // Insert new tags for the video
        insertTagsForVideo($mysqli, $tags, $videoId);

        $_SESSION['message'] = "Video details updated successfully.";
    } else {
        $_SESSION['message'] = "Failed to update video details.";
    }

    header('location: import.php');
    exit;
}

// Function to display videos with descriptions
function displayVideosWithDescriptions($mysqli) {
    $fetch_query = "SELECT * FROM video_tb";
    $videos_result = $mysqli->query($fetch_query);

    while ($row = $videos_result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row['video_id'] . '</td>';
        echo '<td>
                <form method="post" action="">
                    <input type="hidden" name="video_id" value="' . $row['video_id'] . '">
                    <input type="text" name="name" value="' . $row['name'] . '">
                    <textarea name="description" rows="4">' . $row['description'] . '</textarea>
                    <input type="text" name="tags" value="' . getTagsForVideoText($mysqli, $row['video_id']) . '" placeholder="Enter tags">
                    <input type="submit" value="Save" name="but_edit">
                </form>
            </td>';
        echo '<td>
                <video width="160" height="120" controls>
                    <source src="' . $row['location'] . '" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </td>';
        echo '<td>' . getTagsForVideoText($mysqli, $row['video_id']) . '</td>';
        echo '<td><a href="?delete_id=' . $row['video_id'] . '">Delete</a> | <a href="quiz.php?video_id=' . $row['video_id'] . '">Create Quiz</a></td>';
        echo '</tr>';
    }
}
function handleVideoUpload($mysqli) {
    $tags = $_POST['tags'];
    $strand = $_POST['strand'];
    $subjectName = $_POST['subject_name'];
    $description = $_POST['description']; // Added description input

    // Check if the provided strand is valid
    $validStrands = array("STEM", "HUMSS", "ABM");
    if (!in_array($strand, $validStrands)) {
        $_SESSION['message'] = "Invalid strand selected.";
        return;
    }

    // Get the IDs for the selected strand and subject
    $strandId = getStrandId($mysqli, $strand);
    $subjectId = getSubjectId($mysqli, $subjectName);

    $uploadDir = "uploads/";
    $strandFolder = $uploadDir . $strand;

    createFolderIfNotExists($strandFolder);

    $uploadFile = $strandFolder . "/" . basename($_FILES['file']['name']);

    // Check if the video already exists
    $existingVideoQuery = "SELECT COUNT(*) AS count FROM video_tb WHERE location = ?";
    $existingVideoStmt = $mysqli->prepare($existingVideoQuery);
    $existingVideoStmt->bind_param("s", $uploadFile);
    $existingVideoStmt->execute();
    $existingVideoResult = $existingVideoStmt->get_result();
    $existingVideoRow = $existingVideoResult->fetch_assoc();
    $existingVideoCount = $existingVideoRow['count'];

    if ($existingVideoCount > 0) {
        $_SESSION['message'] = "A video with the same name already exists.";
        return;
    }

    if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
        $insertVideoQuery = "INSERT INTO video_tb (name, location, subject_name, strand, strand_id, subject_id, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $insertVideoStmt = $mysqli->prepare($insertVideoQuery);

        if (!$insertVideoStmt) {
            $_SESSION['message'] = "Failed to prepare video insertion statement: " . $mysqli->error;
            return;
        }

        // Ensure that the $strand variable is properly set and passed to the database
        $insertVideoStmt->bind_param("ssssiss", $_FILES['file']['name'], $uploadFile, $subjectName, $strand, $strandId, $subjectId, $description);

        if ($insertVideoStmt->execute()) {
            $videoId = $mysqli->insert_id;

            insertTagsForVideo($mysqli, $tags, $videoId);

            $_SESSION['message'] = "Video uploaded successfully.";
            header('location: import.php');
            exit;
        } else {
            $_SESSION['message'] = "Failed to insert video details into the database: " . $mysqli->error;
        }
    } else {
        $_SESSION['message'] = "Failed to upload video.";
    }
}



function getStrandId($mysqli, $strand) {
    $strandQuery = "SELECT strand_id FROM strands_tb WHERE strand_name = ?";
    $strandStmt = $mysqli->prepare($strandQuery);

    if (!$strandStmt) {
        $_SESSION['message'] = "Failed to prepare strand selection statement: " . $mysqli->error;
        return 0;
    }

    $strandStmt->bind_param("s", $strand);
    $strandStmt->execute();
    $strandResult = $strandStmt->get_result();

    if ($strandResult->num_rows > 0) {
        $strandRow = $strandResult->fetch_assoc();
        return $strandRow['strand_id'];
    } else {
        $insertStrandQuery = "INSERT INTO strands_tb (strand_name) VALUES (?)";
        $insertStrandStmt = $mysqli->prepare($insertStrandQuery);

        if (!$insertStrandStmt) {
            $_SESSION['message'] = "Failed to prepare strand insertion statement: " . $mysqli->error;
            return 0;
        }

        $insertStrandStmt->bind_param("s", $strand);
        $insertStrandStmt->execute();

        return $mysqli->insert_id;
    }
}

function getSubjectId($mysqli, $subjectName) {
    $subjectQuery = "SELECT subject_id FROM subjects_tb WHERE subject_name = ?";
    $subjectStmt = $mysqli->prepare($subjectQuery);

    if (!$subjectStmt) {
        $_SESSION['message'] = "Failed to prepare subject selection statement: " . $mysqli->error;
        return 0;
    }

    $subjectStmt->bind_param("s", $subjectName);
    $subjectStmt->execute();
    $subjectResult = $subjectStmt->get_result();

    if ($subjectResult->num_rows > 0) {
        $subjectRow = $subjectResult->fetch_assoc();
        return $subjectRow['subject_id'];
    } else {
        $insertSubjectQuery = "INSERT INTO subjects_tb (subject_name) VALUES (?)";
        $insertSubjectStmt = $mysqli->prepare($insertSubjectQuery);

        if (!$insertSubjectStmt) {
            $_SESSION['message'] = "Failed to prepare subject insertion statement: " . $mysqli->error;
            return 0;
        }

        $insertSubjectStmt->bind_param("s", $subjectName);
        $insertSubjectStmt->execute();

        return $mysqli->insert_id;
    }
}

// Function to handle video delete
function handleVideoDelete($mysqli) {
    $deleteVideoId = $_GET['delete_id'];

    // Retrieve the strand and subject IDs associated with the video
    $getIdsQuery = "SELECT strand_id, subject_id FROM video_tb WHERE video_id = ?";
    $getIdsStmt = $mysqli->prepare($getIdsQuery);
    $getIdsStmt->bind_param("i", $deleteVideoId);
    $getIdsStmt->execute();
    $getIdsResult = $getIdsStmt->get_result();

    if ($getIdsResult->num_rows > 0) {
        $row = $getIdsResult->fetch_assoc();
        $strandId = $row['strand_id'];
        $subjectId = $row['subject_id'];

        // Delete associated tags from video_tags table
        $deleteTagsQuery = "DELETE FROM video_tags WHERE video_id = ?";
        $deleteTagsStmt = $mysqli->prepare($deleteTagsQuery);
        $deleteTagsStmt->bind_param("i", $deleteVideoId);

        if ($deleteTagsStmt->execute()) {
            // Delete video file from server
            $deleteVideoQuery = "SELECT location FROM video_tb WHERE video_id = ?";
            $deleteVideoStmt = $mysqli->prepare($deleteVideoQuery);
            $deleteVideoStmt->bind_param("i", $deleteVideoId);
            $deleteVideoStmt->execute();
            $deleteVideoResult = $deleteVideoStmt->get_result();

            if ($deleteVideoResult->num_rows > 0) {
                $deleteVideoRow = $deleteVideoResult->fetch_assoc();
                $deleteVideoLocation = $deleteVideoRow['location'];
                unlink($deleteVideoLocation); // Delete the file
            }

            // Delete video entry from database
            $deleteQuery = "DELETE FROM video_tb WHERE video_id = ?";
            $deleteStmt = $mysqli->prepare($deleteQuery);
            $deleteStmt->bind_param("i", $deleteVideoId);

            if ($deleteStmt->execute()) {
                // Delete entry from strands_tb
                $deleteStrandQuery = "DELETE FROM strands_tb WHERE strand_id = ?";
                $deleteStrandStmt = $mysqli->prepare($deleteStrandQuery);
                $deleteStrandStmt->bind_param("i", $strandId);
                $deleteStrandStmt->execute();

                // Delete entry from subjects_tb
                $deleteSubjectQuery = "DELETE FROM subjects_tb WHERE subject_id = ?";
                $deleteSubjectStmt = $mysqli->prepare($deleteSubjectQuery);
                $deleteSubjectStmt->bind_param("i", $subjectId);
                $deleteSubjectStmt->execute();

                $_SESSION['message'] = "Video deleted successfully.";
                header('location: import.php');
                exit;
            } else {
                $_SESSION['message'] = "Failed to delete video.";
            }
        } else {
            $_SESSION['message'] = "Failed to delete associated tags.";
        }
    } else {
        $_SESSION['message'] = "Failed to retrieve strand and subject IDs.";
    }

    header('location: import.php');
    exit;
}

// Function to create folder if not exists
function createFolderIfNotExists($folder) {
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }
}

// Function to insert tags for a video
function insertTagsForVideo($mysqli, $tags, $videoId) {
    $tagsArray = explode(",", $tags);
    foreach ($tagsArray as $tag) {
        $tag = trim($tag);

        if (!empty($tag)) {
            $tag_id = getTagId($mysqli, $tag);

            $insertVideoTagQuery = "INSERT INTO video_tags (video_id, tag_id) VALUES (?, ?)";
            $insertVideoTagStmt = $mysqli->prepare($insertVideoTagQuery);
            $insertVideoTagStmt->bind_param("ii", $videoId, $tag_id);
            $insertVideoTagStmt->execute();
        }
    }
}

// Function to get tag ID
function getTagId($mysqli, $tag) {
    $tagQuery = "SELECT tag_id FROM tags_tb WHERE tag_name = ?";
    $tagStmt = $mysqli->prepare($tagQuery);
    $tagStmt->bind_param("s", $tag);
    $tagStmt->execute();
    $tagResult = $tagStmt->get_result();

    if ($tagResult->num_rows > 0) {
        $tagRow = $tagResult->fetch_assoc();
        return $tagRow['tag_id'];
    } else {
        $insertTagQuery = "INSERT INTO tags_tb (tag_name) VALUES (?)";
        $insertTagStmt = $mysqli->prepare($insertTagQuery);
        $insertTagStmt->bind_param("s", $tag);
        $insertTagStmt->execute();
        return $mysqli->insert_id;
    }
}

// Function to delete tags for a video
function deleteTagsForVideo($mysqli, $videoId) {
    $deleteTagsQuery = "DELETE FROM video_tags WHERE video_id = ?";
    $deleteTagsStmt = $mysqli->prepare($deleteTagsQuery);
    $deleteTagsStmt->bind_param("i", $videoId);
    $deleteTagsStmt->execute();
}

// Fetch videos from the database
$fetch_query = "SELECT * FROM video_tb";
$videos_result = $mysqli->query($fetch_query);

// Function to retrieve tags for a video
function getTagsForVideo($mysqli, $videoId)
{
    $tagsQuery = "SELECT t.tag_name FROM tags_tb t
                  JOIN video_tags vt ON t.tag_id = vt.tag_id
                  WHERE vt.video_id = ?";
    $tagsStmt = $mysqli->prepare($tagsQuery);
    $tagsStmt->bind_param("i", $videoId);
    $tagsStmt->execute();
    $tagsResult = $tagsStmt->get_result();

    $tags = array();
    while ($tagRow = $tagsResult->fetch_assoc()) {
        $tag = $tagRow['tag_name'];
        $tags[] = "<a href='search.php?search_query=%23$tag'>#$tag</a>";
    }

    return implode(', ', $tags);
}

// Function to retrieve tags for a video as plain text
function getTagsForVideoText($mysqli, $videoId)
{
    $tagsQuery = "SELECT t.tag_name FROM tags_tb t
                  JOIN video_tags vt ON t.tag_id = vt.tag_id
                  WHERE vt.video_id = ?";
    $tagsStmt = $mysqli->prepare($tagsQuery);
    $tagsStmt->bind_param("i", $videoId);
    $tagsStmt->execute();
    $tagsResult = $tagsStmt->get_result();

    $tags = array();
    while ($tagRow = $tagsResult->fetch_assoc()) {
        $tag = $tagRow['tag_name'];
        $tags[] = $tag;
    }

    return implode(', ', $tags);
}
?>


<!DOCTYPE html>
<html>

<head>
<style>
    body {
        background-color: #FFFFFF; /* White */
        color: #006400;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    header {
        background-color: #FFFFFF; /* White */
        color: #006400;
        padding: 10px;
        text-align: center;
    }

    main {
        margin: 20px;
    }

    form {
        margin: 20px 0;
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    input[type="file"],
    input[type="text"],
    select {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    /* Style for the custom file input */
    .custom-file-upload {
        background-color: #3498db; /* Dodger Blue */
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        display: inline-block;
    }

    /* Style for the upload button */
    .upload-button {
        background-color: #3498db; /* Dodger Blue */
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        display: inline-block;
    }

    input[type="submit"]:hover,
    .upload-button:hover {
        background-color: #2980b9; /* Darker shade of Dodger Blue */
    }

    table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background-color: #FFFFFF; /* Change the background color to white */
    color: #006400;
    border: 1px solid #008000; /* Add border color */
}

th,
td {
    border: 1px solid #008000;
    padding: 8px;
    text-align: left;
}

th {
    background-color: #008000;
    color: white;
}

tr:nth-child(even) {
    background-color: #D3FCC3;
}


    video {
        width: 50%;
        height: 50%;
        object-fit: cover; /* Ensure the video covers the entire container */
        border-radius: 10px; /* Maintain rounded corners */
        display: block;
        margin-top: 10px;
    }

    a {
        color: #008000;
    }

    a:hover {
        color: #006400;
    }

    /* Add the following styles for Select2 */
    .select2-container {
        width: 100% !important;
    }
</style>


    <!-- Include Select2 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
</head>
<body>

    <!-- Header -->

    <!-- Main content -->
    <main>
        <!-- Upload response -->
        <?php
        if (isset($_SESSION['message'])) {
            echo '<div style="background-color: #D3FCC3; color: #006400; padding: 10px; margin-bottom: 10px;">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        ?>

         <!-- Form for uploading a new video -->
         <form method="post" action="" enctype='multipart/form-data'>
            <label for="file" class="custom-file-upload">Choose Video</label>
            <input type='file' name='file' id="file" style="display: none;" onchange="displayFileName()" />
            <span id="filename-display">No file selected</span>
            <br>

            <label for="strand">Select Strand:</label>
<select name="strand" id="strand" onchange="updateSubjectOptions()">
    <option value="STEM">STEM</option>
    <option value="HUMSS">HUMSS</option>
    <option value="ABM">ABM</option>
    <!-- Add more options if needed -->
</select>

<label for="subject_name">Select Subject:</label>
<select name="subject_name" id="subject_name">
    <!-- Options will be dynamically updated based on the selected strand -->
</select>

            <label for="description">Description:</label>
<textarea name="description" id="description" rows="4"></textarea>


            <label for="tags">Enter Tags (comma-separated):</label>
            <input type="text" name="tags" id="tags" />

            <input type='submit' value='Upload' name='but_upload' class="upload-button">
        </form>

        <!-- Display imported videos and names in a single table -->
        <table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Video</th>
        <th>Subject</th> <!-- New column for subject name -->
        <th>Tags</th>
        <th>Action</th>
    </tr>
    <?php
    while ($row = $videos_result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row['video_id'] . '</td>';
        echo '<td>
                <form method="post" action="">
                    <input type="hidden" name="video_id" value="' . $row['video_id'] . '">
                    <input type="text" name="name" value="' . $row['name'] . '">
                    <input type="text" name="tags" value="' . getTagsForVideoText($mysqli, $row['video_id']) . '" placeholder="Enter tags">
                    <input type="submit" value="Save" name="but_edit">
                </form>
            </td>';
        echo '<td>' . $row['description'] . '</td>';
        echo '<td>
                <video width="160" height="120" controls>
                    <source src="' . $row['location'] . '" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </td>';
        echo '<td>' . $row['subject_name'] . '</td>'; // Display subject name
        echo '<td>' . getTagsForVideoText($mysqli, $row['video_id']) . '</td>';
        echo '<td><a href="?delete_id=' . $row['video_id'] . '">Delete</a> | <a href="quiz.php?video_id=' . $row['video_id'] . '">Create Quiz</a></td>';
        echo '</tr>';
    }
    ?>
</table>

    </main>

    <!-- Include jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <!-- Initialize Select2 on the "subject_name" select element -->
    <script>
    $(document).ready(function () {
        $('#subject_name').select2();
        updateSubjectOptions(); // Call the function to initialize subject options based on the default strand
    });

    function updateSubjectOptions() {
        var strand = $('#strand').val();
        var subjects = {};

        // Define subjects for each strand
        subjects['STEM'] = ['Physics', 'Biology', 'Earth Science'];
        subjects['HUMSS'] = ['Community Engagement', 'Solidarity and Citizenship', 'Philippine Politics and Governance'];
        subjects['ABM'] = ['Business Math', 'Business Finance', 'Applied Economics'];

        // Clear current options
        $('#subject_name').empty();

        // Add new options based on the selected strand
        subjects[strand].forEach(function (subject) {
            $('#subject_name').append($('<option>', {
                value: subject,
                text: subject
            }));
        });
    }

    function displayFileName() {
        var input = document.getElementById('file');
        var display = document.getElementById('filename-display');
        display.textContent = input.files[0].name;
    }
</script>


</body>

</html>
