<?php
echo '<meta http-equiv="refresh" content="5">'; //updates every 5s to show changes

$redis = new Redis();
$redis->connect('redis', 6379);
$redisPassword = getenv('REDIS_PASSWORD');
$redis->auth($redisPassword);

if (!isset($_GET['survey_id'])) {
    echo "No survey ID provided.";
    exit;
}

$surveyId = $_GET['survey_id'];
$surveyData = $redis->get($surveyId);

if (!$surveyData) {
    echo "Survey not found.";
    exit;
}

$surveyData = json_decode($surveyData, true);
$questions = $surveyData['questions'] ?? [];
$answers = $redis->lrange("answers_$surveyId", 0, -1);

if ($answers && !empty($questions)) {
    $results = [];
    foreach ($questions as $index => $question) {
        $results[$index] = ['yes' => 0, 'no' => 0];
    }
    foreach ($answers as $answerJson) {
        $answer = json_decode($answerJson, true);
        foreach ($answer as $qIndex => $response) {
            if (isset($results[$qIndex][$response])) {
                $results[$qIndex][$response]++;
            }
        }
    }
    echo '<h2>Survey Results</h2>';
    echo '<style>
        .bar { height: 24px; display: inline-block; vertical-align: middle; }
        .yes { background: darkolivegreen; }
        .no { background: cadetblue; }
        .label { width: 60px; display: inline-block; }
    </style>';
    foreach ($questions as $index => $question) {
        $yes = $results[$index]['yes'];
        $no = $results[$index]['no'];
        $total = $yes + $no ?: 1;
        $yesWidth = ($yes / $total) * 300;
        $noWidth = ($no / $total) * 300;
        echo '<div>';
        echo '<strong>' . htmlspecialchars($question['text']) . '</strong><br>';
        echo '<span class="label">Yes</span>';
        echo '<div class="bar yes" style="width:' . $yesWidth . 'px"></div> ' . $yes . '<br>';
        echo '<span class="label">No</span>';
        echo '<div class="bar no" style="width:' . $noWidth . 'px"></div> ' . $no . '<br><br>';
        echo '</div>';
    }
} else {
    echo "<p>No answers yet for this survey.</p>"; //just ib case teacher open results before any students reply
}
?>