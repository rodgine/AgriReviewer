<?php
session_start();
include("../../../../connections/db-connect.php");
include("function.php");

// ✅ Make sure the student has answered something
if (empty($_SESSION['gcCart'])) {
    die("⚠️ No answers found in session.");
}

// ✅ Get required session values
$test_id = $_SESSION['test_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;

if (!$test_id || !$user_id) {
    die("⚠️ Missing session data (test_id or user_id).");
}

// 🔹 Fetch exam details
$stmtExam = $conn->prepare("
    SELECT total_questions, passing_rate, access_code
    FROM examproper
    WHERE test_id = ?
");
$stmtExam->execute([$test_id]);
$exam = $stmtExam->fetch(PDO::FETCH_ASSOC);

if (!$exam) {
    die("❌ Exam not found for test_id: " . htmlspecialchars($test_id));
}

$total_questions = (int)$exam['total_questions'];
$passing_rate    = (int)$exam['passing_rate'];
$access_code     = $exam['access_code'];

// 🔹 Initialize variables
$score = 0;

// ✅ Prepare reusable statements
$stmtCorrect = $conn->prepare("SELECT correct_answer FROM questions WHERE q_id = ?");
$stmtSaveAnswer = $conn->prepare("
    INSERT INTO studentdata_exams (student_id, test_id, q_id, access_code, answer, status)
    VALUES (?, ?, ?, ?, ?, ?)
");

// 🔹 Loop through all questions answered
foreach ($_SESSION['gcCart'] as $item) {
    $q_id = $item['q_id'];
    $student_answer = $item['answer'];

    // Fetch correct answer
    $stmtCorrect->execute([$q_id]);
    $correct_answer = $stmtCorrect->fetchColumn();

    if ($correct_answer === false) continue; // Skip if invalid question

    // Determine if correct
    $status = ($student_answer === $correct_answer) ? 1 : 0;
    if ($status === 1) $score++;

    // Save per-question data with student_id included
    $stmtSaveAnswer->execute([
        $user_id,
        $test_id,
        $q_id,
        $access_code,
        $student_answer,
        $status
    ]);
}

// 🔹 Compute results
$percentage = ($total_questions > 0)
    ? round(($score / $total_questions) * 100, 2)
    : 0;

$remarks = ($percentage >= $passing_rate) ? "PASSED" : "FAILED";
$date_taken = date("Y-m-d");

// 🔹 Insert final exam result
$stmtResult = $conn->prepare("
    INSERT INTO studentresult_exams
    (student_id, test_id, score, percentage, remarks, date_taken, access_code)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmtResult->execute([
    $user_id,
    $test_id,
    $score,
    $percentage,
    $remarks,
    $date_taken,
    $access_code
]);

// ✅ Clear answered questions after saving
unset($_SESSION['gcCart']);

// ✅ Redirect to results page with key info
header("Location: testpaper-result.php?" . http_build_query([
    'access_code' => $access_code,
    'total_questions' => $total_questions,
    'passing_rate' => $passing_rate
]));
exit;
?>