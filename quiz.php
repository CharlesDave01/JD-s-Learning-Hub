<?php
include("config.php");

session_start(); // Start the session

// Check if the form is submitted
if (isset($_POST['create_quiz'])) {
    $video_id = $_POST['video_id'];

    // Process and insert quiz questions
    for ($i = 1; $i <= 10; $i++) {
        $quizQuestion = $_POST['question_' . $i];
        $optionA = $_POST['option_a_' . $i];
        $optionB = $_POST['option_b_' . $i];
        $optionC = $_POST['option_c_' . $i];
        $correctOption = $_POST['correct_option_' . $i];

        // Insert quiz question into quiz_tb
        $insertQuizQuery = "INSERT INTO quiz_tb (video_id, question, option_a, option_b, option_c, correct_option) VALUES (?, ?, ?, ?, ?, ?)";
        $insertQuizStmt = $mysqli->prepare($insertQuizQuery);
        $insertQuizStmt->bind_param("isssss", $video_id, $quizQuestion, $optionA, $optionB, $optionC, $correctOption);
        $insertQuizStmt->execute();
    }

    $_SESSION['message'] = "Quiz created successfully.";
    header('location: quiz.php');
    exit;
}

// Fetch videos from the database
$fetch_query = "SELECT * FROM video_tb";
$videos_result = $mysqli->query($fetch_query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Create Quiz</title>
    <style>
        body {
            background-color: #1e1e1e; /* Dark grey */
            color: #ffffff; /* White */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        form {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #333333; /* Dark grey */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #ffffff; /* White */
        }

        select,
        textarea,
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #555555; /* Dark grey */
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
            background-color: #333333; /* Dark grey */
            color: #ffffff; /* White */
        }

        div {
            margin-bottom: 20px;
        }

        input[type='submit'] {
            background-color: #3498db; /* Dodger Blue */
            color: white;
            border: none;
            border-radius: 5px;
            padding: 15px 20px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type='submit']:hover {
            background-color: #2980b9; /* Darker shade of Dodger Blue */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Quiz creation response styling */
        .message {
            margin-top: 20px;
            padding: 10px;
            background-color: #4CAF50; /* Green */
            color: white;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <!-- Quiz creation response -->
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>

    <form method="post" action="">
        <label for="video_id">Select Video:</label>
        <select name="video_id" id="video_id">
            <?php while ($row = $videos_result->fetch_assoc()) : ?>
                <option value="<?php echo $row['video_id']; ?>"><?php echo $row['name']; ?></option>
            <?php endwhile; ?>
        </select>

        <!-- Display 10 sets of quiz question fields -->
        <?php for ($i = 1; $i <= 10; $i++) : ?>
            <div style="background-color: <?php echo $i % 2 == 0 ? '#333333' : '#222222'; ?>;">
                <label>Question <?php echo $i; ?>:</label>
                <textarea name="question_<?php echo $i; ?>" rows="3" cols="50" style="background-color: #333333; color: #ffffff;"></textarea><br>
                <label>Option A:</label><input type="text" name="option_a_<?php echo $i; ?>" style="background-color: #333333; color: #ffffff;" /><br>
                <label>Option B:</label><input type="text" name="option_b_<?php echo $i; ?>" style="background-color: #333333; color: #ffffff;" /><br>
                <label>Option C:</label><input type="text" name="option_c_<?php echo $i; ?>" style="background-color: #333333; color: #ffffff;" /><br>
                
                <!-- Use a dropdown menu for selecting the correct option -->
                <label style="color: #ffffff;">Correct Option:</label>
                <select name="correct_option_<?php echo $i; ?>" style="background-color: #333333; color: #ffffff;">
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                </select><br>
            </div>
        <?php endfor; ?>

        <input type='submit' value='Create Quiz' name='create_quiz'>
    </form>

</body>

</html>
