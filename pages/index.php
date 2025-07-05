<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!-- index.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SurveyBy</title>
    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>
    <div class="container">
        <h1>Ready to create a survey by you? SurveyBy</h1>
        <button id="showFormbtn">Create Survey</button>

        <div id="survey" class="hidden">
            <form method="POST" action="save_survey.php">
                <p>A survey by: <input type="text" name="creator" placeholder="your name" required></p>

                <div id="questionsGroup">
                    <div class="questionBlock">
                        <label>Question 1</label><br>
                        <input type="text" name="questions[0][text]" placeholder="Enter your question" required><br>
                    </div>
                </div>

                <button type="button" id="newQuestion">New question</button>
                <button type="submit" id="submit">Save survey</button>
            </form>
        </div>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>