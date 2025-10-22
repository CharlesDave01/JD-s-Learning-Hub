<?php
include("config.php");

// Fetch favorite videos from the database
$fetchFavoritesQuery = "SELECT v.* FROM video_tb v
                        INNER JOIN favorites f ON v.video_id = f.video_id";
$fetchFavorites = mysqli_query($mysqli, $fetchFavoritesQuery);

// Check if a video removal request has been made
if(isset($_POST['remove_video'])){
    $videoIdToRemove = $_POST['remove_video'];
    // Remove the video from favorites
    $removeQuery = "DELETE FROM favorites WHERE video_id = ?";
    $stmt = $mysqli->prepare($removeQuery);
    $stmt->bind_param('i', $videoIdToRemove);
    $stmt->execute();
    // Refresh the page after removing the video
    header("Location: favorites.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorite Videos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4; /* Light grey background */
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333; /* Dark text color */
        }

        .favorites-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px; /* Gap between videos */
            padding: 20px;
        }

        .favorite-video {
            flex: 1 1 300px; /* Responsive width */
            padding: 20px;
            background-color: #ffffff; /* White background */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1); /* Shadow effect */
            transition: transform 0.3s ease; /* Smooth scaling on hover */
        }

        .favorite-video:hover {
            transform: translateY(-5px); /* Move up on hover */
        }

        .favorite-video h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 20px;
            color: #333; /* Dark text color */
            text-align: center;
        }

        .favorite-video video {
            display: block;
            margin: 0 auto;
            width: 100%;
            border-radius: 5px; /* Slight rounded corners */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Shadow effect */
        }

        .favorite-video form {
            margin-top: 15px;
            text-align: center;
        }

        .favorite-video button {
            background-color: #000000; /* Black background */
            color: #ffffff; /* White text color */
            border: none;
            border-radius: 25px; /* Rounded corners */
            padding: 10px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease; /* Smooth transition */
            font-size: 16px;
        }

        .favorite-video button:hover {
            background-color: #333333; /* Darker background on hover */
        }

    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorite Videos</title>
    <!-- Add your CSS stylesheets or include external CSS files here -->
</head>
<body>

    <h1>My Favorite Videos</h1>
    <div class="favorites-container">
    <?php
    // Loop through the favorite videos and display them
    while ($row = mysqli_fetch_assoc($fetchFavorites)) {
        $videoId = $row['video_id'];
        $name = $row['name'];
        $location = $row['location'];
        // You can display the video however you want (e.g., using HTML5 video tag)
        echo "<div class='favorite-video'>
                <h3>$name</h3>
                <video src='$location' controls width='400' height='300'></video>
                <form method='post' action='favorites.php'>
                    <input type='hidden' name='remove_video' value='$videoId'>
                    <button type='submit'>Remove</button>
                </form>
              </div>";
    }
    ?>

    <!-- Add your HTML content for the favorites page here -->

</body>
</html>
