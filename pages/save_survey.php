<?php
$redis = new Redis();
$redis->connect('redis', 6379);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $creator = isset($_POST['creator']) ? $_POST['creator'] : 'anonymous';
    $questions = isset($_POST['questions']) ? $_POST['questions'] : [];

    $surveyId = uniqid('survey_', false);

    $surveyData = [
        'creator' => $creator,
        'questions' => $questions
    ];

    $redis->set($surveyId, json_encode($surveyData));

    echo "<p>Survey saved with ID: $surveyId</p>";
    echo "<p>Scan this QR code to take the survey:</p>";
    echo "<img src='generate_qr.php?survey_id=" . urlencode($surveyId) . "' alt='QR Code'>";

    // Fetch answers
    $answersJson = $redis->get("answer_$surveyId");
    if ($answersJson) {
        $answers = json_decode($answersJson, true);
        $results = [];
        foreach ($questions as $index => $question) {
            $results[$index] = ['yes' => 0, 'no' => 0];
        }
        foreach ($answers as $answer) {
            foreach ($answer as $qIndex => $response) {
                if (isset($results[$qIndex][$response])) {
                    $results[$qIndex][$response]++;
                }
            }
        }
        // Display bar chart
        echo '<h2>Survey Results</h2>';
        echo '<style>
            .bar { height: 24px; display: inline-block; vertical-align: middle; }
            .yes { background: #4caf50; }
            .no { background: #f44336; }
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
        echo "<p>No answers yet for this survey.</p>";
    }
} else {
    echo "Invalid request.";
}
?>
