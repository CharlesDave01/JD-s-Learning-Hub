<?php
// Include the config.php file to initialize $mysqli
include("config.php");
// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page
    header('Location: Login.php');
    exit();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the video_id is provided in the URL
if (isset($_GET['video_id'])) {
    $videoId = $_GET['video_id'];

    // Fetch subject name based on video_id
    $subjectQuery = mysqli_query($mysqli, "SELECT subject_name FROM video_tb WHERE video_id = $videoId");
    if ($subjectQuery) {
        $subjectData = mysqli_fetch_assoc($subjectQuery);
        $subjectName = $subjectData['subject_name'];
    } else {
        $subjectName = "Unknown"; // Default subject name if query fails
    }
    
    // Fetch the number of quiz questions created by the admin
    $adminQuestionsQuery = mysqli_query($mysqli, "SELECT COUNT(*) AS total_questions FROM quiz_tb WHERE video_id = $videoId");
    if ($adminQuestionsQuery) {
        $adminQuestions = mysqli_fetch_assoc($adminQuestionsQuery);
        $totalAdminQuestions = $adminQuestions['total_questions'];
    } else {
        $totalAdminQuestions = 0; // Default value if query fails
    }

    // Limit the number of questions to the minimum of admin-created questions and 10
    $questionsLimit = min($totalAdminQuestions, 10);

    // Fetch quiz questions for the given video (limit to $questionsLimit questions)
    $quizQuery = "SELECT question, option_a, option_b, option_c, correct_option FROM quiz_tb WHERE video_id = ? LIMIT $questionsLimit";
    $quizStmt = $mysqli->prepare($quizQuery);
    $quizStmt->bind_param("i", $videoId);
    $quizStmt->execute();
    $quizResult = $quizStmt->get_result();

    // Display quiz questions or "No available questions" message
    echo "<!DOCTYPE html>
            <html lang='en'>
            <head>
                <title>Quiz</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        background-color: #1a1a1a; /* Dark background */
                        color: #ffffff; /* White text color */
                        margin: 0;
                        padding: 0;
                    }

                    header {
                        background-color: #333333; /* Dark gray header */
                        color: #ffffff;
                        padding: 10px;
                        text-align: center;
                    }

                    form {
                        max-width: 800px;
                        margin: 20px auto;
                        padding: 20px;
                        background-color: #333333; /* Dark gray background for the form */
                        border-radius: 10px; /* Rounded corners */
                        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                    }

                    .question-box {
                        background-color: #f9f9f9; /* Light grey */
                        padding: 15px;
                        margin-bottom: 20px;
                        border-radius: 5px;
                        color: #333333; /* Dark text color for questions */
                    }

                    label {
                        display: block;
                        margin-bottom: 10px;
                    }

                    input[type='radio'] {
                        margin-right: 10px;
                    }

                    button {
                        background-color: #4CAF50; /* Green */
                        color: white;
                        border: none;
                        border-radius: 5px;
                        padding: 10px 20px;
                        font-size: 18px;
                        cursor: pointer;
                        transition: background-color 0.3s ease, box-shadow 0.3s ease;
                    }

                    button:hover {
                        background-color: #45a049; /* Darker Green on Hover */
                        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    }

                    #resultsContainer {
                        margin-top: 20px;
                        padding: 20px;
                        background-color: #fff; /* White background for results container */
                        border-radius: 10px; /* Rounded corners */
                        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                        color: #333333; /* Dark text color for results */
                    }
                </style>
            </head>
            <body>

            <header>";
    // Display subject name in the header
    echo "<h1>Quiz - Subject: $subjectName</h1>";
    echo "</header>";

    if ($questionsLimit > 0) {
        echo "<form id='quizForm'>";
        $questionNumber = 1;

        while ($quizRow = $quizResult->fetch_assoc()) {
            echo "<div class='question-box' id='question_$questionNumber'>
                    <p>Question $questionNumber: {$quizRow['question']}</p>";

            if ($quizRow['option_a'] || $quizRow['option_b'] || $quizRow['option_c']) {
                echo "<label>Option A: <input type='radio' name='answer_$questionNumber' value='A'> {$quizRow['option_a']}</label>
                      <label>Option B: <input type='radio' name='answer_$questionNumber' value='B'> {$quizRow['option_b']}</label>
                      <label>Option C: <input type='radio' name='answer_$questionNumber' value='C'> {$quizRow['option_c']}</label>";
            } else {
                echo "<p>No available choices</p>";
            }

            echo "</div>";
            $questionNumber++;
        }

        echo "<button type='button' onclick='submitQuiz($videoId, $questionsLimit)'>Submit Quiz</button>";
        echo "</form>";
        // Results container
        echo "<div id='resultsContainer'></div>";
    } else {
        echo "<div class='question-box'>
                <p>No available questions</p>
              </div>";
    }

    echo "<script>
function submitQuiz(videoId, questionsLimit) {
    var selectedChoices = {";

    for ($i = 1; $i <= $questionsLimit; $i++) {
        echo "\"question_$i\": document.querySelector('input[name=\"answer_$i\"]:checked') ? document.querySelector('input[name=\"answer_$i\"]:checked').value : null";
        if ($i < $questionsLimit) {
            echo ",";
        }
    }

    echo "};

    console.log(selectedChoices);

    // Fetch correct answers from the server
    fetch('fetchCorrectAnswers.php?videoId=' + videoId + '&questionsLimit=' + questionsLimit)
        .then(response => response.json())
        .then(correctAnswers => {
            if (correctAnswers !== undefined && correctAnswers.length === questionsLimit) {
                // Compare selected choices with correct answers
                var score = 0;
                var mistakes = {};

                for (var i = 1; i <= questionsLimit; i++) {
                    var userAnswer = selectedChoices['question_' + i];
                    var correctAnswer = correctAnswers[i - 1];

                    if (userAnswer === correctAnswer) {
                        score++;
                    } else {
                        mistakes['question_' + i] = {
                            'user_answer': userAnswer,
                            'correct_answer': correctAnswer
                        };
                    }
                }

                // Display results
                var resultsContainer = document.getElementById('resultsContainer');
                resultsContainer.innerHTML = '<h3>Results</h3>';
                resultsContainer.innerHTML += '<p>Score: ' + score + '/' + questionsLimit + '</p>';

                if (Object.keys(mistakes).length > 0) {
                    resultsContainer.innerHTML += '<h4>Mistakes</h4>';
                    for (var question in mistakes) {
                        resultsContainer.innerHTML += '<p>' + question + ': Your answer - ' + mistakes[question]['user_answer'] + ', Correct answer - ' + mistakes[question]['correct_answer'] + '</p>';
                    }
                }
            } else {
                console.log('Correct answers are not received or incomplete.');
            }
        })
        .catch(error => {
            console.error('Error in fetching correct answers:', error);
        });
}
</script>";

} else {
    // Handle the case when video_id is not provided
    echo "Video ID not found";
}

echo "</body>
    </html>";
?>
