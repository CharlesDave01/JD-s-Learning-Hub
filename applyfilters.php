<?php
// applyFilters.php

// Assuming you have a database connection established
include("config.php");

// Retrieve filter values from the GET request
$gradeLevel = $_GET['grade_level'];
$strand = $_GET['strand'];
$semester = $_GET['semester'];
$videoName = $_GET['video_name'];

// Build the SQL query based on the selected filters
$sql = "SELECT * FROM video_tb WHERE 1";

if (!empty($gradeLevel)) {
    $sql .= " AND grade_level = '$gradeLevel'";
}

if (!empty($strand)) {
    $sql .= " AND strand = '$strand'";
}

if (!empty($semester)) {
    $sql .= " AND semester = '$semester'";
}

if (!empty($videoName)) {
    $sql .= " AND name LIKE '%$videoName%'";
}

// Execute the query
$result = mysqli_query($mysqli, $sql);

// Process and display the filtered videos
while ($row = mysqli_fetch_assoc($result)) {
    // Display the videos based on the filtered results
    // You can customize this part based on your requirements
    echo "<div class='video-container'>
            <a href='singleVideo.php?video_id={$row['video_id']}'>
                <!-- Display video information -->
            </a>
          </div>";
}

// Close the database connection
mysqli_close($mysqli);
?>
