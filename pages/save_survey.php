<?php
$scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
$host = $_SERVER['HTTP_HOST'];
$baseUrl = $scheme . '://' . $host;

$redis = new Redis();
$redis->connect('redis', 6379); //db or redis?
$redisPassword = getenv('REDIS_PASSWORD');
$redis->auth($redisPassword);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $creator = isset($_POST['creator']) ? $_POST['creator'] : 'anonymous';
    $questions = isset($_POST['questions']) ? $_POST['questions'] : [];

    $surveyId = uniqid('survey_', false);

    $surveyData = [
        'creator' => $creator,
        'questions' => $questions
    ];

    $redis->set($surveyId, json_encode($surveyData));

    echo "<p>{$baseUrl}/display_survey.php?survey_id=$surveyId</p>";
    echo "<p>Scan this QR code to take the survey:</p>";
    echo "<img src='generate_qr.php?survey_id=" . urlencode($surveyId) . "' alt='QR Code'>";

    echo '<form action="display_results.php" method="get" style="margin-top:20px;">
            <input type="hidden" name="survey_id" value="' . htmlspecialchars($surveyId) . '">
            <button type="submit">View Survey Results</button>
          </form>';

} else {
    echo "Invalid request.";
}
?>