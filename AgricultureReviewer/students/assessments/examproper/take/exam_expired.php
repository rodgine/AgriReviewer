<?php
include("../../../../connections/db-connect.php");
include("function.php");

if (isset($_SESSION['test_id']) && isset($_SESSION['user_id'])) {   
    $test_id = $_SESSION['test_id'];
    $user_id = $_SESSION['user_id'];

    // 🔹 Get exam info
    $stmt = $conn->prepare("SELECT total_questions, passing_rate, access_code 
                            FROM examproper WHERE test_id = ?");
    $stmt->execute([$test_id]);
    $exam = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($exam) {
        $total_questions = (int)$exam['total_questions'];
        $passing_rate    = (int)$exam['passing_rate'];
        $access_code     = $exam['access_code'];

        // 🔹 Fetch ALL questions linked via tblexamquestion
        $stmtQ = $conn->prepare("
            SELECT Q.q_id, Q.correct_answer
            FROM tblexamquestion EQ
            JOIN questions Q ON EQ.q_id = Q.q_id
            WHERE EQ.access_code = ?
        ");
        $stmtQ->execute([$access_code]);
        $questions = $stmtQ->fetchAll(PDO::FETCH_ASSOC);

        $score = 0;

        foreach ($questions as $q) {
            $q_id = $q['q_id'];
            $correct_answer = $q['correct_answer'];

            // See if student answered this question
            $student_answer = null;
            if (!empty($_SESSION['gcCart'])) {
                foreach ($_SESSION['gcCart'] as $item) {
                    if ($item['q_id'] == $q_id) {
                        $student_answer = $item['answer'];
                        break;
                    }
                }
            }

            // If no answer → mark as wrong
            if ($student_answer === null) {
                $status = 0;
                $student_answer = "No Answer";
            } else {
                $status = ($student_answer === $correct_answer) ? 1 : 0;
                if ($status === 1) {
                    $score++;
                }
            }

            // 🔹 Save each answer to studentdata_exams
            $sql = "INSERT INTO studentdata_exams (student_id, test_id, q_id, access_code, answer, status) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmtSave = $conn->prepare($sql);
            $stmtSave->execute([$user_id, $test_id, $q_id, $access_code, $student_answer, $status]);
        }

        // 🔹 Compute percentage & remarks
        $percentage = ($total_questions > 0) ? round(($score / $total_questions) * 100, 2) : 0;
        $remarks = ($percentage >= $passing_rate) ? "PASSED" : "FAILED";
        $date_taken = date("Y-m-d");

        // 🔹 Save final result (avoid duplicate entry)
        $chk = $conn->prepare("SELECT id FROM studentresult_exams WHERE student_id = ? AND test_id = ?");
        $chk->execute([$user_id, $test_id]);
        if ($chk->rowCount() == 0) {
            $sql = "INSERT INTO studentresult_exams 
                    (student_id, test_id, score, percentage, remarks, date_taken, access_code) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($sql);
            $stmtInsert->execute([$user_id, $test_id, $score, $percentage, $remarks, $date_taken, $access_code]);
        }

        // 🔹 Clear cart after saving
        unset($_SESSION['gcCart']);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Exam Expired</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff4e50, #f9d423);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }
    .expired-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      padding: 2.5rem;
      max-width: 500px;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }
    .expired-icon {
      font-size: 4rem;
      color: #dc3545;
      margin-bottom: 1rem;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="expired-card">
    <div class="expired-icon">⚠️</div>
    <h2 class="text-danger fw-bold">Exam Expired</h2>
    <p class="text-muted mt-3">
      Your exam session has been automatically submitted because you left the exam window.<br>
      All unanswered items were marked as <b>incorrect</b>.
    </p>
    <div class="mt-4">
      <a href="../index.php" class="btn btn-danger btn-lg px-4">
        <i class="bi bi-box-arrow-right"></i> Return to Dashboard
      </a>
    </div>
  </div>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>