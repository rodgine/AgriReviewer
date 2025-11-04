<?php
include("../../../../connections/db-connect.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['test_id'])) {
    exit("Not authorized");
}

$user_id = $_SESSION['user_id'];
$test_id = $_SESSION['test_id'];

// 1. Get all questions for this exam
$stmt = $conn->prepare("
    SELECT Q.q_id, Q.correct_answer
    FROM tblexamquestion EQ
    JOIN questions Q ON EQ.q_id = Q.q_id
    WHERE EQ.access_code = (SELECT access_code FROM examproper WHERE test_id = ?)
");
$stmt->execute([$test_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Calculate score
$score = 0;
$total = count($questions);

foreach ($questions as $q) {
    $qid = $q['q_id'];
    $correct = $q['correct_answer'];

    $given = $_SESSION['gcCart'][$qid]['answer'] ?? null;

    if ($given && $given === $correct) {
        $score++;
    }
}

// 3. Save results (avoid duplicate insert)
$stmtCheck = $conn->prepare("SELECT * FROM studentresult_exams WHERE test_id=? AND student_id=?");
$stmtCheck->execute([$test_id, $user_id]);

if ($stmtCheck->rowCount() === 0) {
    $percentage = ($total > 0) ? round(($score / $total) * 100, 2) : 0;
    $stmtInsert = $conn->prepare("
        INSERT INTO studentresult_exams (student_id, test_id, score, total, percentage, status)
        VALUES (?, ?, ?, ?, ?, 'Expired')
    ");
    $stmtInsert->execute([$user_id, $test_id, $score, $total, $percentage]);
}

// Clear session cart
unset($_SESSION['gcCart']);

echo "submitted";
