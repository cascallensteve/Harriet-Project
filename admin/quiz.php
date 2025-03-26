<?php
session_start();

// When the lecturer posts a quiz, parse the quiz text and store it in the session.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["action"]) && $_POST["action"] == "post_quiz") {
        $quizContent = trim($_POST["quiz_content"]);
        // Parse the quiz content: expects lines starting with "Question:" and "Answer:" separated by blank lines.
        $lines = preg_split('/\r\n|\r|\n/', $quizContent);
        $quiz = array();
        $current_question = "";
        $current_answer = "";
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line == "") {
                // Blank line signals end of a question block
                if ($current_question !== "" && $current_answer !== "") {
                    $quiz[] = array("question" => $current_question, "answer" => $current_answer);
                }
                $current_question = "";
                $current_answer = "";
                continue;
            }
            if (stripos($line, "Question:") === 0) {
                $current_question = trim(substr($line, 9));
            } elseif (stripos($line, "Answer:") === 0) {
                $current_answer = trim(substr($line, 7));
            }
        }
        // Add the last question block if necessary
        if ($current_question !== "" && $current_answer !== "") {
            $quiz[] = array("question" => $current_question, "answer" => $current_answer);
        }
        $_SESSION["quiz"] = $quiz;
        $_SESSION["message"] = "Quiz posted successfully!";
        header("Location: quiz_system.php");
        exit();
    } elseif (isset($_POST["action"]) && $_POST["action"] == "submit_quiz") {
        // Student submission: auto-mark answers
        if (!isset($_SESSION["quiz"])) {
            $_SESSION["message"] = "No quiz available.";
            header("Location: quiz_system.php");
            exit();
        }
        $quiz = $_SESSION["quiz"];
        $score = 0;
        $results = array();
        foreach ($quiz as $index => $q) {
            $userAnswer = isset($_POST["answer_" . $index]) ? trim($_POST["answer_" . $index]) : "";
            $correctAnswer = trim($q["answer"]);
            $isCorrect = (strcasecmp($userAnswer, $correctAnswer) == 0);
            if ($isCorrect) {
                $score++;
            }
            $results[] = array(
                "question" => $q["question"],
                "your_answer" => $userAnswer,
                "correct_answer" => $correctAnswer,
                "is_correct" => $isCorrect
            );
        }
        $_SESSION["results"] = $results;
        $_SESSION["score"] = $score;
        header("Location: quiz_system.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Quiz System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .word-editor {
            width: 100%;
            height: 200px;
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-4">Online Quiz System</h1>

    <!-- Message Display -->
    <?php if (isset($_SESSION["message"])): ?>
        <div class="bg-green-100 text-green-800 p-2 mb-4">
            <?php 
            echo $_SESSION["message"]; 
            unset($_SESSION["message"]);
            ?>
        </div>
    <?php endif; ?>

    <!-- Lecturer Section: Create & Post Quiz -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-semibold mb-4">Lecturer: Create and Post Quiz</h2>
        <p class="mb-2 text-gray-700">Enter your quiz using the following format:</p>
        <pre class="bg-gray-200 p-2 rounded mb-4">
Question: What is 2+2?
Answer: 4

Question: What is the capital of Kenya?
Answer: Nairobi
        </pre>
        <form action="quiz_system.php" method="POST">
            <div id="wordEditor" class="word-editor" contenteditable="true">
                <!-- Default content that can be modified -->
                Question: What is 2+2?
Answer: 4

Question: What is the capital of Kenya?
Answer: Nairobi
            </div>
            <input type="hidden" name="quiz_content" id="quiz_content">
            <input type="hidden" name="action" value="post_quiz">
            <button type="button" onclick="postQuiz()" class="bg-blue-500 text-white px-4 py-2 rounded mt-4">Post Quiz to Students</button>
        </form>
    </div>

    <!-- Student Section: Take Quiz -->
    <?php if (isset($_SESSION["quiz"])): ?>
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-semibold mb-4">Student: Take Quiz</h2>
        <form action="quiz_system.php" method="POST">
            <input type="hidden" name="action" value="submit_quiz">
            <?php foreach ($_SESSION["quiz"] as $index => $q): ?>
                <div class="mb-4">
                    <label class="block text-gray-800 font-semibold mb-2">
                        <?php echo ($index + 1) . ". " . htmlspecialchars($q["question"]); ?>
                    </label>
                    <input type="text" name="answer_<?php echo $index; ?>" class="w-full border p-2 rounded" placeholder="Your answer">
                </div>
            <?php endforeach; ?>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Submit Quiz</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Results Section -->
    <?php if (isset($_SESSION["results"])): ?>
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-semibold mb-4">Quiz Results</h2>
        <p class="mb-4">Your Score: <?php echo $_SESSION["score"]; ?> / <?php echo count($_SESSION["quiz"]); ?></p>
        <?php foreach ($_SESSION["results"] as $result): ?>
            <div class="mb-4 border-b pb-2">
                <p class="font-semibold"><?php echo htmlspecialchars($result["question"]); ?></p>
                <p>Your Answer: <?php echo htmlspecialchars($result["your_answer"]); ?> 
                   <?php echo $result["is_correct"] ? '<span class="text-green-600">(Correct)</span>' : '<span class="text-red-600">(Incorrect)</span>'; ?>
                </p>
                <?php if (!$result["is_correct"]): ?>
                    <p>Correct Answer: <?php echo htmlspecialchars($result["correct_answer"]); ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php 
    unset($_SESSION["results"]); 
    unset($_SESSION["score"]);
    endif; 
    ?>

</div>

<script>
function postQuiz() {
    // Extract the quiz content from the word editor
    var content = document.getElementById("wordEditor").innerText;
    document.getElementById("quiz_content").value = content;
    // Submit the form so that PHP can parse and store the quiz
    document.forms[0].submit();
}
</script>

</body>
</html>
