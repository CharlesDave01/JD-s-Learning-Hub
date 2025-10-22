<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to the login page
    header('Location: Login.php');
    exit();
}

// The rest of your page content goes here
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

        /* Video container styles */
        .video-container {
            margin: 20px; /* Adjust top margin for the fixed header */
            border: 2px solid #000000; /* Black */
            padding: 15px;
            display: inline-block;
            width: 400px; /* Increased width for a larger video box */
            box-sizing: border-box;
            background-color: white; /* White background for video container */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px; /* Rounded corners */
            transition: transform 0.3s ease;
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
            width: 100%;
            height: auto;
            display: block;
            border-radius: 5px; /* Slight rounded corners */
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
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>



    <div class="categories-section">
        <div class="category-container">
            <span class="category-label">Strand:</span>
            <select class="category-dropdown" id="strandDropdown">
                <option value="all">All</option>
                <option value="stem">STEM</option>
                <option value="humss">HUMSS</option>
                <option value="abm">ABM</option>
            </select>
        </div>

        <div class="category-container">
            <span class="category-label">Subjects:</span>
            <select class="category-dropdown" id="subjectsDropdown">
                <option value="all">All</option>
                <option value="physics">Physics</option>
                <option value="biology">Biology</option>
                <option value="earthScience">Earth Science</option>
                <option value="communityEngagement">Community Engagement</option>
                <option value="solidarityAndCitizenship">Solidarity and Citizenship</option>
                <option value="philippinePoliticsAndGovernance">Philippine Politics and Governance</option>
                <option value="businessMath">Business Math</option>
                <option value="businessFinance">Business Finance</option>
                <option value="appliedEconomics">Applied Economics</option>
            </select>
        </div>

        </div>
    </div>

    <?php
    // Your existing PHP code
    ?>

<script>
        var strandDropdown = document.getElementById('strandDropdown');
        var subjectsDropdown = document.getElementById('subjectsDropdown');

        strandDropdown.addEventListener('change', filterVideos);
        subjectsDropdown.addEventListener('change', filterVideos);
        strandDropdown.addEventListener('change', updateSubjectsDropdown);

        function updateSubjectsDropdown() {
            var selectedStrand = strandDropdown.value;
            var subjects = subjectsDropdown;

            // Clear previous options
            subjects.innerHTML = '';

            // Populate Subjects dropdown based on selected Strand
            if (selectedStrand === 'stem') {
                addOption(subjects, 'all', 'All');
                addOption(subjects, 'Physics', 'Physics');
                addOption(subjects, 'Biology', 'Biology');
                addOption(subjects, 'Earth Science', 'Earth Science');
            } else if (selectedStrand === 'humss') {
                addOption(subjects, 'all', 'All');
                addOption(subjects, 'Community Engagement', 'Community Engagement');
                addOption(subjects, 'Solidarity and Citizenship', 'Solidarity and Citizenship');
                addOption(subjects, 'Philippine Politics and Governance', 'Philippine Politics and Governance');
            } else if (selectedStrand === 'abm') {
                addOption(subjects, 'all', 'All');
                addOption(subjects, 'Business Math', 'Business Math');
                addOption(subjects, 'Business Finance', 'Business Finance');
                addOption(subjects, 'Applied Economics', 'Applied Economics');
            }
        }

        function addOption(selectElement, value, text) {
            var option = document.createElement('option');
            option.value = value;
            option.text = text;
            selectElement.add(option);
        }

        function filterVideos() {
            var selectedStrand = strandDropdown.value;
            var selectedSubject = subjectsDropdown.value;

            var videos = document.querySelectorAll('.video-container');

            videos.forEach(function (video) {
                var strand = video.dataset.strand;
                var subject = video.dataset.subject;

                // Show or hide based on the selected categories
                var showStrand = selectedStrand.toLowerCase() === 'all' || selectedStrand.toLowerCase() === strand.toLowerCase();
                var showSubject = selectedSubject.toLowerCase() === 'all' || selectedSubject.toLowerCase() === subject.toLowerCase();

                if (showStrand && showSubject) {
                    video.style.display = 'block';
                } else {
                    video.style.display = 'none';
                }
            });
        }
    </script>

</body>

</html>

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

$fetchVideosQuery = "SELECT v.*, s.strand_name, sb.subject_name, GROUP_CONCAT(t.tag_name) AS tags
FROM video_tb v
LEFT JOIN video_tags vt ON v.video_id = vt.video_id
LEFT JOIN tags_tb t ON vt.tag_id = t.tag_id
LEFT JOIN strands_tb s ON v.strand_id = s.strand_id
LEFT JOIN subjects_tb sb ON v.subject_id = sb.subject_id
GROUP BY v.video_id
ORDER BY v.video_id DESC";

$fetchVideos = mysqli_query($mysqli, $fetchVideosQuery);
while ($row = mysqli_fetch_assoc($fetchVideos)) {
    $videoId = $row['video_id'];
    $name = $row['name'];
    $strand = $row['strand_name'];
    $subject = $row['subject_name'];
    $description = $row['description']; // Added description

    // Get tags for the video
    $tags = getTagsForVideo($mysqli, $videoId);

    echo "<div class='video-container' data-strand='$strand' data-subject='$subject'>
        <a href='singleVideo.php?video_id=$videoId'>
            <video src='" . $row['location'] . "' controls width='300px' height='180px'></video>
            <div class='video-info'>
                <span>$name</span>
                <p>Description: $description</p> <!-- Display description -->
                <div class='video-tags'>
                    Tags: " . renderClickableTags($tags) . "
                </div>
            </div>
        </a>
        <button class='favorite-button' onclick='addToFavorites(\"$videoId\")'>Add to Favorites</button>

        <button onclick='takeQuiz($videoId)'>Take Quiz</button>
    </div>";
}

function renderClickableTags($tags)
{
    $renderedTags = array_map(
        function ($tag) {
            return "<a href='search.php?search_query=" . urlencode($tag) . "'>$tag</a>";
        },
        $tags
    );
    return implode(', ', $renderedTags);
}

?>


<script>
    
    function addToFavorites(videoId) {
        // Send an AJAX request to addToFavorites.php
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'addToFavorites.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                // Handle the response
                alert(xhr.responseText);
            }
        };
        xhr.send('videoId=' + videoId);
    }
    function takeQuiz(videoId) {
        // Navigate to the takeQuiz.php page with the video_id
        window.location.href = 'takeQuiz.php?video_id=' + videoId;
    }
</script>

</body>
</html>
