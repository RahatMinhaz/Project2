<?php
// quiz_app.php

// Function to evaluate the quiz
function evaluateQuiz(array $questions, array $answers): int {
    $score = 0;
    foreach ($questions as $index => $question) {
        if (isset($answers[$index]) && strtolower(trim($answers[$index])) === strtolower(trim($question['correct']))) {
            $score++;
        }
    }
    return $score;
}

// Define a new set of quiz questions
$questions = [
    ['question' => 'Which planet is known as the Red Planet?', 'correct' => 'Mars'],
    ['question' => 'What is the largest ocean on Earth?', 'correct' => 'Pacific'],
    ['question' => 'In which year did the Titanic sink?', 'correct' => '1912'],
];

// Collect user answers
$answers = [];
foreach ($questions as $index => $q) {
    echo ($index + 1) . ". " . $q['question'] . "\n";
    echo "Your answer: ";
    $answer = trim(fgets(STDIN)); // terminal input
    $answers[] = $answer;
}

// Evaluate the quiz
$score = evaluateQuiz($questions, $answers);
$total = count($questions);

// Display results
echo "\nYou scored $score out of $total.\n";

// Provide feedback
if ($score === $total) {
    echo "Excellent job!\n";
} elseif ($score > $total / 2) {
    echo "Good effort!\n";
} else {
    echo "Better luck next time!\n";
}
?>
