<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if videoId is set and not empty
    if (isset($_POST["videoId"]) && !empty($_POST["videoId"])) {
        // Sanitize the input
        $videoId = mysqli_real_escape_string($mysqli, $_POST["videoId"]);
        
        // Check if the video is not already in favorites to avoid duplicates (optional)
        $checkQuery = "SELECT * FROM favorites WHERE video_id = $videoId";
        $checkResult = mysqli_query($mysqli, $checkQuery);
        if (mysqli_num_rows($checkResult) == 0) {
            // Insert the video into the favorites table
            $insertQuery = "INSERT INTO favorites (video_id) VALUES ('$videoId')";
            if (mysqli_query($mysqli, $insertQuery)) {
                echo "Video added to favorites successfully.";
            } else {
                echo "Error: " . mysqli_error($mysqli);
            }
        } else {
            echo "This video is already in your favorites.";
        }
    } else {
        echo "Invalid videoId parameter.";
    }
} else {
    echo "Invalid request method.";
}
?>
