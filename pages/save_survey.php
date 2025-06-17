<?php
$redis = new Redis();
$redis->connect('redis', 6379);

// Check if POST data is received
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $creator = isset($_POST['creator']) ? $_POST['creator'] : 'anonymous';
    $questions = isset($_POST['questions']) ? $_POST['questions'] : [];

    // Generate unique ID
    $surveyId = uniqid('survey_', true);

    // Prepare survey data
    $surveyData = [
        'creator' => $creator,
        'questions' => $questions
    ];

    // Save as JSON string
    $redis->set($surveyId, json_encode($surveyData));

    echo "<p>Survey saved with ID: $surveyId</p>";
    echo "<p><a href='index.php'>Back to home</a></p>";
    echo "<p>Scan this QR code to take the survey:</p>";
    echo "<img src='generate_qr.php?survey_id=" . urlencode($surveyId) . "' alt='QR Code'>";
} else {
    echo "Invalid request.";
}
?>
