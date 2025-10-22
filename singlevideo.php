<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JD's Repo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff; /* White background */
        }

        /* Header styles */
        header {
            position: relative;
            background-color: #000000; /* Black background */
            padding: 15px; /* Add padding to create space around the elements */
            z-index: 1000; /* Ensure the header stays on top */
            display: flex; /* Use flexbox to align items horizontally */
            justify-content: space-between; /* Align items with space between them */
        }

        .header-title {
            /* Other styles */
            font-family: 'Your Chosen Font', Arial, sans-serif; /* Add your preferred font family */
            font-size: 30px; /* Adjust the font size as needed */
        }

        .search-container {
            display: flex; /* Use flexbox to align items horizontally */
            justify-content: center; /* Center items horizontally */
            align-items: center; /* Align items vertically */
            flex-grow: 1; /* Allow the search container to grow and occupy remaining space */
        }

        .search-container form {
            display: flex;
            align-items: center;
        }

        .search-container input[type=text] {
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            width: 300px;
            outline: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            color: #000000;
            background-color: #ffffff;
        }

        .search-container button {
            background-color: #000000;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            margin-left: 10px;
        }

        .search-container button:hover {
            background-color: #808080;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* User dropdown styles */
        .user-container {
            display: flex;
            align-items: center;
            margin-left: auto;
            position: relative; /* Add relative positioning */
            z-index: 999; /* Ensure it's on top of other elements */
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
            border-radius: 5px;
            right: 0%; /* Position the dropdown content to the left */
            left: 100%;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
            right: auto; /* Reset right positioning */
            left: -450%; /* Position the dropdown content to the left */
            right: 100%;
        }

        /* Categories section styles */
        .categories-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 0; /* Remove top margin */
            padding: 15px;
            background-color: #f0f0f0; /* Light grey background for categories */
        }

        .category-container {
            display: flex;
            align-items: center;
            margin-right: 20px; /* Adjust margin as needed */
        }

        .category-label {
            margin-right: 10px;
        }

        .category-dropdown {
            width: 150px; /* Adjust width as needed */
        }

        /* Profile container styles */
        .profile-container {
            display: flex;
            align-items: center;
            margin-right: 20px; /* Adjust margin as needed */
        }

        .profile-container .button {
            background-color: #000000; /* Black */
            color: white; /* White text color */
            border: none;
            border-radius: 25px; /* Rounded corners */
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-container .button:hover {
            background-color: #808080; /* Grey on Hover */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .video-container {
    text-align: center; /* Center video and button */
    margin: 0 auto; /* Center the video horizontally */
    border: 2px solid #000000; /* Black */
    padding: 15px;
    width: 800px; /* Increased width for a larger video box */
    box-sizing: border-box;
    background-color: white; /* White background for video container */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px; /* Rounded corners */
    transition: transform 0.3s ease;
    display: flex; /* Use flexbox */
    flex-direction: column; /* Stack children vertically */
    align-items: center; /* Center children horizontally */
    justify-content: center; /* Center children vertically */
}


        .video-container:hover {
            transform: scale(1.05); /* Scale up on hover for a subtle effect */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .video-container a {
            text-decoration: none;
            color: #000000; /* Black text color */
            cursor: pointer;
        }

        .video-info {
            margin-top: 15px;
        }

        .video-info span,
        .video-stats span {
            margin-right: 10px;
        }

        .video-info span,
        .favorite-icon::before {
            color: #000000; /* Black */
        }

        .video-stats span,
        .views-icon::before {
            color: #000000; /* Black */
        }

        .video-tags {
            margin-top: 10px;
            color: #666; /* Grey text color */
        }

        video {
            width: 100%; /* Adjusted width */
            height: auto; /* Auto height to maintain aspect ratio */
            display: block;
            border-radius: 5px; /* Slight rounded corners */
        }

        /* Quiz button styles */
        .take-quiz-button {
            background-color: #000000; /* Black background */
            color: white; /* White text color */
            border: none;
            border-radius: 25px; /* Rounded corners */
            padding: 12px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            font-size: 16px;
            margin-top: 20px; /* Add space between video and button */
        }

        .take-quiz-button:hover {
            background-color: #808080; /* Grey on hover */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <header>
        <div class="header-title"><a href="userindex.php">JD's Repo</a></div>

        <div class="search-container">
            <form action="search.php" method="GET">
                <input type="text" name="search_query" placeholder="Search videos...">
                <button type="submit">Search</button>
            </form>
        </div>

        <div class="user-container">
            <div class="profile-container">
                <button class="button" onclick="location.href='favorites.php'"><i class="fas fa-heart"></i></button>
            </div>
            <div class="dropdown">
                <button onclick="location.href='#'"><i class="fas fa-user"></i></button>
                <div class="dropdown-content">
                    <a href="Userprofile.php">View Profile</a>
                    <a href="Login.php">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <?php
include("config.php");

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
        $tags[] = '#' . $tagRow['tag_name'];
    }

    return $tags;
}

// Fetch video details
$videoId = isset($_GET['video_id']) ? $_GET['video_id'] : null;
if ($videoId) {
    $videoQuery = mysqli_query($mysqli, "SELECT * FROM video_tb WHERE video_id = $videoId");
    $video = mysqli_fetch_assoc($videoQuery);
    if ($video) {
        echo "<title>" . htmlspecialchars($video['name']) . " - Single Video Page</title>";
    } else {
        echo "<title>Video not found - Single Video Page</title>";
    }
} else {
    echo "<title>Single Video Page</title>";
}

// Function to render clickable tags
function renderClickableTags($tags) {
    if (is_array($tags)) {
        // If $tags is an array, convert it to a string
        $tags = implode(',', $tags);
    }

    $tagsArray = explode(',', $tags);
    $renderedTags = array_map(
        function ($tag) {
            return "<a href='search.php?search_query=" . urlencode("#" . $tag) . "'>$tag</a>";
        },
        $tagsArray
    );
    return implode(', ', $renderedTags);
}

if (isset($_GET['video_id'])) {
    $videoId = $_GET['video_id'];
    $videoQuery = mysqli_query($mysqli, "SELECT * FROM video_tb WHERE video_id = $videoId");
    $video = mysqli_fetch_assoc($videoQuery);

    if ($video) {
        echo "<title>" . htmlspecialchars($video['name']) . " - Single Video Page</title>";
        echo "<div class='video-container'>
                <video src='" . $video['location'] . "' controls width='600' height='auto' muted></video>
                <div class='video-info'>
                    <span>" . $video['name'] . "</span>
                    <p>Description: " . $video['description'] . "</p> <!-- Display description -->
                    <div class='video-tags'>
                        Tags: " . renderClickableTags(getTagsForVideo($mysqli, $videoId)) . "
                    </div>
                </div>
                <div class='quiz-container'>
                    <button class='take-quiz-button' onclick='takeQuiz($videoId)'>Take Quiz</button>
                </div>
            </div>";

        echo "</body>
                <script>
                    function takeQuiz(videoId) {
                        // Redirect to the takeQuiz.php page with the video_id
                        window.location.href = 'takeQuiz.php?video_id=' + videoId;
                    }
                </script>
              </html>";
    } else {
        echo "<title>Video not found - Single Video Page</title>";
        echo "Video not found";
    }
} else {
    echo "<title>Single Video Page</title>";
    echo "Video not found";
}

?>
</body>

</html>
