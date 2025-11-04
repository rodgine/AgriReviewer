<?php 
include("../../header.php"); 

$user_id = $_SESSION['user_id'];
$test_id = $_GET['test_id'];

// 🔹 Get the latest pre-test attempt per test
$stmtAttempt = $conn->prepare("
  SELECT 
    T.test_desc AS description,
    T.test_subject AS subject,
    SRT.student_id,
    SRT.score,
    SRT.percentage,
    SRT.remarks,
    SRT.date_taken,
    'Pre-test' AS type,
    T.test_id
  FROM studentresult_test AS SRT
  JOIN tests AS T ON SRT.test_id = T.test_id
  WHERE SRT.student_id = ?
    AND SRT.test_id = ?
    AND SRT.date_taken = (
      SELECT MAX(sr2.date_taken)
      FROM studentresult_test AS sr2
      WHERE sr2.test_id = SRT.test_id
      AND sr2.student_id = SRT.student_id
    )
");
$stmtAttempt->execute([$user_id, $test_id]);
$pretest = $stmtAttempt->fetch(PDO::FETCH_ASSOC);

if (!$pretest) {
  die("❌ No pre-test result found for this student.");
}

// 🔹 Fetch the latest attempt ID
$stmtAccess = $conn->prepare("
  SELECT SDT.ID_PERTAKE 
  FROM studentdata_tests AS SDT
  WHERE SDT.student_id = ? AND SDT.test_id = ?
  ORDER BY SDT.id DESC LIMIT 1
");
$stmtAccess->execute([$user_id, $test_id]);
$attempt = $stmtAccess->fetch(PDO::FETCH_ASSOC);
$access_code = $attempt['ID_PERTAKE'] ?? null;

// 🔹 Fetch all question-answer pairs including rationale
$stmt = $conn->prepare("
  SELECT Q.subject, Q.question_desc, Q.correct_answer, Q.rationale, SDT.answer, SDT.status
  FROM studentdata_tests AS SDT
  JOIN questions AS Q ON Q.q_id = SDT.q_id
  WHERE SDT.student_id = ? AND SDT.test_id = ? AND SDT.ID_PERTAKE = ?
");
$stmt->execute([$user_id, $test_id, $access_code]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Compute subject-wise stats
$subject_scores = [];
$mc_score = 0;
foreach ($rows as $row) {
  $subject = $row['subject'] ?? 'General';
  if (!isset($subject_scores[$subject])) {
    $subject_scores[$subject] = ['score' => 0, 'total' => 0];
  }
  $subject_scores[$subject]['total']++;
  if ($row['status'] == 1) {
    $subject_scores[$subject]['score']++;
    $mc_score++;
  }
}
?>
<style>
  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap");
  body {
    font-family: "Poppins", sans-serif;
    color: #000;
    background-color: #fff;
  }
  .table th {
    background-color: #2c3e50;
    color: #fff;
    text-align: center;
  }
  .rationale-box {
    background: #f8f8f8;
    border-left: 4px solid #3498db;
    padding: 10px;
    font-size: 13px;
    margin-top: 8px;
    border-radius: 3px;
  }
  .badge {
    padding: 6px 10px;
    border-radius: 4px;
    font-size: 13px;
  }
  .bg-success {
    background-color: #5cb85c;
    color: white;
  }
  .bg-danger {
    background-color: #d9534f;
    color: white;
  }
</style>

<body onload="print()">
<section class="content">
  <div class="row">
    <div class="col-md-12">

      <div class="content-wrapper">
        <section class="content-header">
          <h3 class="fw-bold">Student Pre-Test Results</h3>
          <p><strong>Test:</strong> <?= htmlspecialchars($pretest['description']); ?></p>
          <p><strong>Date Taken:</strong> <?= htmlspecialchars($pretest['date_taken']); ?></p>
        </section>

        <section class="content">
          <div class="box box-primary">
            <div class="box-body table-responsive">

              <!-- Questions & Answers Table -->
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="40%">Question</th> 
                    <th width="20%">Student Answer</th>
                    <th width="20%">Correct Answer</th>
                    <th width="10%">Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $row): ?>
                    <tr>
                      <td>
                        <?= htmlspecialchars($row['question_desc']); ?>
                        <?php if (!empty($row['rationale'])): ?>
                          <div class="rationale-box">
                            <strong>Rationale:</strong> <?= htmlspecialchars($row['rationale']); ?>
                          </div>
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($row['answer']); ?></td>
                      <td><?= htmlspecialchars($row['correct_answer']); ?></td>
                      <td class="text-center">
                        <?php if ($row['status'] == 1): ?>
                          <img src="../../../img/check.jpg" width="25" alt="Correct">
                        <?php else: ?>
                          <img src="../../../img/wrong.jpg" width="25" alt="Wrong">
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>

              <!-- Subject-wise Overview -->
              <div class="mt-4">
                <h4 class="fw-bold">Subject-wise Overview</h4>
                <table class="table table-bordered text-center">
                  <thead>
                    <tr>
                      <th>Subject</th>
                      <th>Score</th>
                      <th>Percentage</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($subject_scores as $subj => $data): 
                      $subj_percentage = round(($data['score'] / $data['total']) * 100, 2);
                      $subj_remarks = ($subj_percentage >= 75) ? "PASSED" : "FAILED";
                      $badge_class = ($subj_remarks == "PASSED") ? "bg-success" : "bg-danger";
                    ?>
                    <tr>
                      <td><?= htmlspecialchars($subj) ?></td>
                      <td><?= $data['score'] ?>/<?= $data['total'] ?></td>
                      <td><?= $subj_percentage ?>%</td>
                      <td><span class="badge <?= $badge_class ?>"><?= $subj_remarks ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <!-- Overall Result -->
              <?php
                $total_questions = array_sum(array_column($subject_scores, 'total'));
                $computed_percentage = round(($mc_score / $total_questions) * 100, 2);
                $remarks = ($computed_percentage >= 75) ? "PASSED" : "FAILED";
              ?>
              <div class="well text-center" style="margin-top:30px;">
                <h4><strong>Overall Result</strong></h4>
                <p><strong>Score:</strong> <?= $mc_score ?>/<?= $total_questions ?> 
                  (<?= $computed_percentage ?>%)</p>
                <span class="badge <?= ($remarks == 'PASSED' ? 'bg-success' : 'bg-danger') ?>">
                  <?= $remarks ?>
                </span>
              </div>

            </div>
          </div>
        </section>
      </div>

    </div>
  </div>
</section>
</body>
</html>

<?php include("../../footer.php"); ?>