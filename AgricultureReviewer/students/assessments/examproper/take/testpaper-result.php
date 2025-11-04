<?php 
include("../../../../connections/db-connect.php");

// ✅ Get values from session and GET params
$test_id = $_SESSION['test_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;

$access_code      = $_GET['access_code']      ?? '';
$total_questions  = (int)($_GET['total_questions'] ?? 0);
$passing_rate     = (int)($_GET['passing_rate'] ?? 0);

// 🚨 Safety check
if (!$test_id || !$user_id || !$access_code) {
  die("❌ Missing required exam data.");
}

// 🔹 Fetch questions + answers
$stmt = $conn->prepare("
  SELECT q.*, e.answer, e.status, eq.subject 
  FROM questions q
  JOIN studentdata_exams e ON q.q_id = e.q_id
  JOIN tblexamquestion eq ON q.q_id = eq.q_id AND eq.access_code = e.access_code
  WHERE e.access_code = ? AND e.student_id = ?
");
$stmt->execute([$access_code, $user_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Group questions by subject
$grouped = [];
foreach ($questions as $q) {
  $subject = $q['subject'];
  if (!isset($grouped[$subject])) {
    $grouped[$subject] = [
      'questions' => [],
      'score' => 0,
      'total' => 0,
    ];
  }
  $grouped[$subject]['questions'][] = $q;
  $grouped[$subject]['score'] += ($q['status'] == '1') ? 1 : 0;
  $grouped[$subject]['total']++;
}

// 🔹 Identify low-performing subjects (≤ 50%)
$low_subjects = [];
foreach ($grouped as $sub => $data) {
  $perc = ($data['total'] > 0) ? ($data['score'] / $data['total']) * 100 : 0;
  if ($perc <= 50) {
    $low_subjects[] = $sub;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Exam Results</title>
  <link rel="stylesheet" href="../../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: #f8f8f8;
      padding: 30px;
      color: #333;
    }
    .box {
      background: #fff;
      padding: 20px;
      border-radius: 6px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px #ccc;
    }
    .correct { color: green; font-weight: bold; }
    .wrong { color: red; font-weight: bold; }
    .subject-header {
      background: #e0e0e0;
      padding: 10px;
      border-radius: 4px;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .question-table th, .question-table td {
      vertical-align: middle !important;
    }
    .progress-label {
      margin-bottom: 5px;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="text-center">Exam Result Summary</h2>
  <hr>

  <?php if (!empty($low_subjects)): ?>
    <div class="alert alert-warning text-center">
      <strong>Low Performing Subjects:</strong> <?= implode(', ', $low_subjects) ?> — scored 50% or below.
    </div>
  <?php endif; ?>

  <?php foreach ($grouped as $subject => $data): 
    $subject_score = $data['score'];
    $subject_total = $data['total'];
    $subject_percentage = ($subject_total > 0) ? round(($subject_score / $subject_total) * 100, 2) : 0;
    $is_low = in_array($subject, $low_subjects);

    // ✅ Bootstrap 5 classes
    if ($subject_percentage >= 75) {
      $progress_class = "bg-success";
    } elseif ($subject_percentage >= 51) {
      $progress_class = "bg-warning";
    } else {
      $progress_class = "bg-danger";
    }
  ?>
    <div class="box">
      <div class="subject-header">
        <?= htmlspecialchars($subject) ?> — Score: <?= $subject_score ?>/<?= $subject_total ?> (<?= $subject_percentage ?>%)
        <?php if ($is_low): ?>
          <span class="badge bg-danger">Low Performing Subject</span>
        <?php endif; ?>
      </div>

      <table class="table table-striped table-bordered question-table">
        <thead>
          <tr>
            <th style="width: 5%;">#</th>
            <th style="width: 40%;">Question</th>
            <th style="width: 15%;">Your Answer</th>
            <th style="width: 15%;">Correct Answer</th>
            <th style="width: 10%;">Remarks</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['questions'] as $index => $q): ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= htmlspecialchars($q['question_desc']) ?></td>
            <td><?= htmlspecialchars($q['answer']) ?></td>
            <td><?= htmlspecialchars($q['correct_answer']) ?></td>
            <td>
              <?php if ($q['status'] == '1'): ?>
                <span class="correct">✔</span>
              <?php else: ?>
                <span class="wrong">✘</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Progress Bar -->
      <div class="progress-label">Progress</div>
      <div class="progress">
        <div class="progress-bar <?= $progress_class ?>" role="progressbar" 
             style="width: <?= $subject_percentage ?>%;">
          <?= $subject_percentage ?>%
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="text-center">
    <a href="../index.php" class="btn btn-success btn-lg">Done</a>
  </div>
</div>

</body>
</html>
