
<?php
session_start();
require_once __DIR__ . "/backend/db.php";

// Check whether a student is logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: stuLogin.html");
    exit;
}

$quizId = isset($_GET["quiz_id"]) ? (int)$_GET["quiz_id"] : 0;

if ($quizId <= 0) {
    die("Invalid quiz selected.");
}

// Retrieve quiz information
$stmt = $conn->prepare(
    "SELECT quiz_id, title, description, question_count, duration
     FROM quiz
     WHERE quiz_id = ? AND status = 'Published'"
);
$stmt->bind_param("i", $quizId);
$stmt->execute();
$quiz = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$quiz) {
    die("Quiz not found or unavailable.");
}

// Retrieve questions and their answer options
$stmt = $conn->prepare(
    "SELECT q.question_id, q.question_number, q.question_text,
            ao.option_label, ao.option_text
     FROM question q
     INNER JOIN answer_option ao
        ON q.question_id = ao.question_id
     WHERE q.quiz_id = ?
     ORDER BY q.question_number, ao.option_label"
);
$stmt->bind_param("i", $quizId);
$stmt->execute();
$result = $stmt->get_result();

$questions = [];

while ($row = $result->fetch_assoc()) {
    $id = $row["question_id"];

    if (!isset($questions[$id])) {
        $questions[$id] = [
            "question_number" => $row["question_number"],
            "question_text" => $row["question_text"],
            "options" => []
        ];
    }

    $questions[$id]["options"][] = [
        "label" => $row["option_label"],
        "text" => $row["option_text"]
    ];
}

$stmt->close();

$studentName = htmlspecialchars(
    $_SESSION["student_name"] ?? "Student",
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Quiz | Take Quiz</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="quiz-taking.css">
</head>

<body id="take-quiz-page">

<header class="student-navbar">
    <div class="student-brand">
        <span class="student-logo">
            <img src="assets/icons/eQuiz%20icon_green.png"
                 alt="e-Quiz logo">
        </span>
        <span>e-Quiz</span>
    </div>

    <div class="student-user">
        <span class="student-name">
            <?php echo $studentName; ?>
        </span>

        <button class="student-logout"
                type="button"
                onclick="window.location.href='stuLogin.html'">
            Logout
        </button>
    </div>
</header>

<main class="quiz-taking-container">

    <section class="quiz-taking-heading">

        <a href="viewQuizzes.html" class="back-link">
            ← Back to Available Quizzes
        </a>

        <h1><?php echo htmlspecialchars($quiz["title"]); ?></h1>

        <p>
            <?php echo htmlspecialchars($quiz["description"]); ?>
        </p>

        <div class="quiz-taking-details">
            <span>
                📝 <?php echo count($questions); ?> Questions
            </span>

            <span>
                ⏱ <?php echo (int)$quiz["duration"]; ?> Minutes
            </span>
        </div>

    </section>

    <?php if (count($questions) === 0): ?>

        <p class="no-questions">
            No questions are available for this quiz yet.
        </p>

    <?php else: ?>

        <form id="quizForm" action="backend/submit-quiz.php"
              method="POST">

            <input type="hidden" name="quiz_id"
                   value="<?php echo $quizId; ?>">

            <div class="quiz-progress-card">
                <span>Answer all questions before submitting.</span>
                <span id="answeredCount">0 / <?php echo count($questions); ?> answered</span>
            </div>

            <?php foreach ($questions as $questionId => $question): ?>

                <article class="student-question-card">

                    <h2>
                        Question <?php echo (int)$question["question_number"]; ?>
                    </h2>

                    <p class="student-question-text">
                        <?php echo htmlspecialchars(
                            $question["question_text"]
                        ); ?>
                    </p>

                    <div class="student-answer-options">

                        <?php foreach ($question["options"] as $option): ?>

                            <label class="student-answer-option">

                                <input
                                    type="radio"
                                    name="answers[<?php echo (int)$questionId; ?>]"
                                    value="<?php echo htmlspecialchars(
                                        $option["label"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ); ?>"
                                    required
                                >

                                <span>
                                    <strong>
                                        <?php echo htmlspecialchars(
                                            $option["label"]
                                        ); ?>.
                                    </strong>

                                    <?php echo htmlspecialchars(
                                        $option["text"]
                                    ); ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </article>

            <?php endforeach; ?>

            <div class="quiz-submit-section">

                <p>Review your answers before submitting.</p>

                <button type="submit" class="submit-quiz-btn">
                    Submit Quiz →
                </button>

            </div>

        </form>

    <?php endif; ?>

</main>

<script>
const quizForm = document.getElementById("quizForm");

if (quizForm) {

    const totalQuestions = <?php echo count($questions); ?>;
    const answeredCount = document.getElementById("answeredCount");

    function updateAnsweredCount() {

        const answered = new Set(
            Array.from(
                quizForm.querySelectorAll(
                    'input[type="radio"]:checked'
                )
            ).map(input => input.name)
        ).size;

        answeredCount.textContent =
            answered + " / " + totalQuestions + " answered";
    }

    quizForm.addEventListener("change", updateAnsweredCount);

    quizForm.addEventListener("submit", function(event) {

        if (!confirm("Are you sure you want to submit your quiz?")) {
            event.preventDefault();
        }

    });
}
</script>

</body>
</html>
