<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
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
    left: 100%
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
    right: 100%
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
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ffffff; /* White background */
            color: #333; /* Dark text color */
            margin: 0;
            padding: 0;
        }

        .video-container {
            display: inline-block; /* Display videos in a row */
            margin: 20px;
            background-color: #ffffff; /* White background */
            border: 2px solid #000000; /* Black border */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1); /* Shadow effect */
            transition: transform 0.3s ease; /* Smooth scaling on hover */
        }

        .video-container:hover {
            transform: scale(1.05); /* Scale up on hover */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Shadow effect on hover */
        }

        .video-container video {
            width: 320px; /* Fixed width for consistency */
            height: 180px; /* Fixed height for consistency */
            object-fit: cover; /* Maintain aspect ratio */
            border-radius: 10px 0 0 10px; /* Rounded corners (left side) */
        }

        .video-info {
            padding: 16px;
        }

        .video-info span {
            font-size: 18px; /* Larger font size */
            font-weight: bold;
            margin-bottom: 8px;
            color: #333; /* Dark text color */
        }

        .video-stats span {
            margin-right: 16px;
            font-size: 14px;
            color: #555; /* Grey text color */
        }

        .video-tags {
            margin-top: 8px;
            font-size: 14px;
            color: #555; /* Grey text color */
        }

        .video-tags a {
            margin-right: 8px;
            color: #2ecc71; /* Green tag color */
            text-decoration: none;
        }

        .video-tags a:hover {
            text-decoration: underline;
        }

        form {
            margin-top: 8px;
        }

        button {
            background-color: #000000; /* Black background */
            color: #ffffff; /* White text color */
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s ease; /* Smooth transition */
        }

        button:hover {
            background-color: #333333; /* Darker background on hover */
        }
        .profile-container {
    display: flex;
    align-items: center;
    margin-right: 20px; /* Adjust margin as needed */
}

.profile-container .button {
    background-color: #000000; /* Black */
    color: #ffffff; /* White text color */
    border: none;
    border-radius: 25px; /* Rounded corners */
    padding: 12px 20px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    font-size: 14px;
}

.profile-container .button:hover {
    background-color: #808080; /* Grey on Hover */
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
    
</body>
<?php
include("config.php");

if (isset($_GET['search_query'])) {
    $searchQuery = $_GET['search_query'];

    // Check if the search query starts with '#', indicating it's a tag search
    if (substr($searchQuery, 0, 1) === '#') {
        $tagName = substr($searchQuery, 1); // Remove '#' from the tag name

        $searchVideosQuery = "SELECT v.*, GROUP_CONCAT(t.tag_name) AS tags
                              FROM video_tb v
                              LEFT JOIN video_tags vt ON v.video_id = vt.video_id
                              LEFT JOIN tags_tb t ON vt.tag_id = t.tag_id
                              WHERE t.tag_name = ?
                              GROUP BY v.video_id
                              ORDER BY v.video_id DESC";
        $searchVideosStmt = $mysqli->prepare($searchVideosQuery);

        if (!$searchVideosStmt) {
            echo "Error in query preparation: " . mysqli_error($mysqli);
            exit();
        }

        $searchVideosStmt->bind_param("s", $tagName);
        $searchVideosStmt->execute();
        $searchVideosResult = $searchVideosStmt->get_result();
    } else {
        // Use the search query to fetch relevant videos from the database
        $searchVideosQuery = "SELECT v.*, GROUP_CONCAT(t.tag_name) AS tags
                              FROM video_tb v
                              LEFT JOIN video_tags vt ON v.video_id = vt.video_id
                              LEFT JOIN tags_tb t ON vt.tag_id = t.tag_id
                              WHERE v.name LIKE ? OR t.tag_name LIKE ?
                              GROUP BY v.video_id
                              ORDER BY v.video_id DESC";
        $searchVideosStmt = $mysqli->prepare($searchVideosQuery);

        if (!$searchVideosStmt) {
            echo "Error in query preparation: " . mysqli_error($mysqli);
            exit();
        }

        $searchQueryWildcard = "%$searchQuery%";
        $searchVideosStmt->bind_param("ss", $searchQueryWildcard, $searchQueryWildcard);
        $searchVideosStmt->execute();
        $searchVideosResult = $searchVideosStmt->get_result();
    }

    if (!$searchVideosResult) {
        echo "Error in query execution: " . mysqli_error($mysqli);
        exit();
    }

    if (mysqli_num_rows($searchVideosResult) > 0) {
        while ($row = mysqli_fetch_assoc($searchVideosResult)) {
            $videoId = $row['video_id'];
            $location = $row['location'];
            $name = $row['name'];

            // Fetch actual views and favorites from the database
            $statsQuery = mysqli_query($mysqli, "SELECT * FROM video_stats WHERE video_id = $videoId");
            $stats = mysqli_fetch_assoc($statsQuery);
            $views = $stats ? $stats['views'] : 0;
            $favorites = $stats ? $stats['favorites'] : 0;

            // Get tags for the video
            $tags = renderClickableTags($row['tags']);

            echo "<div class='video-container'>
                    <video src='".$location."' controls width='320px' height='180px'></video>     
                    <div class='video-info'>
                        <span><a href='singleVideo.php?video_id=".$videoId."'>".$name."</a></span>
                        <div class='video-stats'>
                            <span>Views: ".$views."</span>
                            <span>Favorites: ".$favorites."</span>
                        </div>
                        <div class='video-tags'>
                            Tags: " . $tags . "
                        </div>
                        <form method='post'>
                            <input type='hidden' name='video_id' value='".$videoId."'>
                            <button type='submit' name='add_to_favorites'>Add to Favorites</button>
                        </form>
                    </div>
                </div>";
        }
    } else {
        echo "No results found.";
    }

    if (isset($_POST['add_to_favorites'])) {
        $videoId = $_POST['video_id'];
        updateVideoStats($videoId, 'favorites');
    }

    // Close the statement and result set
    $searchVideosStmt->close();
    $searchVideosResult->close();
}

function renderClickableTags($tags) {
    $tagsArray = explode(',', $tags);
    $renderedTags = array_map(
        function ($tag) {
            return "<a href='search.php?search_query=" . urlencode("#" . $tag) . "'>$tag</a>";
        },
        $tagsArray
    );
    return implode(', ', $renderedTags);
}
?>
