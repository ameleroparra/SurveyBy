<?php
// save_survey.php

$redis = new Redis();
$redis->connect('redis', 6379); // 'redis' is the service name in docker-compose

// Check if POST data is received
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $creator = isset($_POST['creator']) ? $_POST['creator'] : 'anonymous';
    $questions = isset($_POST['questions']) ? $_POST['questions'] : [];

    // Generate unique survey ID
    $surveyId = uniqid('survey_', true);

    // Prepare survey data
    $surveyData = [
        'creator' => $creator,
        'questions' => $questions
    ];

    // Save as JSON string in Redis
    $redis->set($surveyId, json_encode($surveyData));

    echo "<p>Survey saved with ID: $surveyId</p>";
    echo "<p><a href='index.php'>Back to home</a></p>";
} else {
    echo "Invalid request.";
}
?>
