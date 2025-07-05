<?php
$redis = new Redis();
$redis->connect('redis', 6379);
$redisPassword = getenv('REDIS_PASSWORD');
$redis->auth($redisPassword);

// get survey id and its data
$surveyId = $_GET['survey_id'];
$surveyDataJson = $redis->get($surveyId);

// Decode the data
$surveyData = json_decode($surveyDataJson, true);
$creator = $surveyData['creator'];
$questions = $surveyData['questions'];

// Handle form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['answers'];
    // Save answers to Redis
    $redis->rpush("answers_$surveyId", json_encode($answers));
    // Redirect to results page
    header("Location: display_results.php?survey_id=$surveyId");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Survey by <?php echo htmlspecialchars($creator); ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
    <h1>Survey by <?php echo htmlspecialchars($creator); ?></h1>
    <form method="POST">
        <?php foreach ($questions as $index => $question): ?>
            <div class="questionBlock">
                <label><?php echo htmlspecialchars($question['text']); ?></label><br>
                <input type="radio" name="answers[<?php echo $index; ?>]" value="yes" required> Yes
                <input type="radio" name="answers[<?php echo $index; ?>]" value="no" required> No
            </div>
        <?php endforeach; ?>
        <button type="submit">Submit Answers</button>
    </form>
</div>
</body>
</html>
