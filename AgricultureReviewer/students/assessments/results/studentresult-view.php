<?php 
include("../../header.php"); 

$user_id   = $_SESSION['user_id'];
$test_id   = $_GET['test_id'];
$percentage = $_GET['percentage']; // passed from link

// 🔹 Get exam details (including access_code)
$stmt1 = $conn->prepare("SELECT * FROM examproper WHERE test_id = ?");
$stmt1->execute([$test_id]);
$exam = $stmt1->fetch(PDO::FETCH_ASSOC);

if (!$exam) {
    die("❌ Exam not found.");
}

$total_questions = $exam['total_questions'];
$passing_rate    = $exam['passing_rate'];
$access_code     = $exam['access_code'];

// 🔹 Get student answers for this exam (include rationale)
$stmt = $conn->prepare("
  SELECT 
    Q.subject, 
    Q.question_desc, 
    Q.correct_answer, 
    Q.rationale,
    ST.answer, 
    ST.status
  FROM studentdata_exams ST
  JOIN questions Q ON Q.q_id = ST.q_id
  WHERE ST.student_id = ? 
    AND ST.test_id = ?
");
$stmt->execute([$user_id, $test_id]);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$mc_score = 0;
$subject_scores = []; // track per subject
?>
<style>
  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap");

  body {
    font-family: "Poppins", sans-serif;
    color: black;
    background-color: white;
    letter-spacing: 0.5px;
  }

  .table th, .table td {
    vertical-align: middle !important;
  }

  .rationale-box {
    background: #f9f9f9;
    border-left: 4px solid #007bff;
    padding: 8px 12px;
    margin-top: 6px;
    font-size: 13px;
    color: #333;
    font-style: italic;
  }
</style>

<body onload="print()">
<section class="content">
  <div class="row">
    <div class="col-md-12">

      <div class="content-wrapper">
        <section class="content-header">
          <h1 class="fw-bold">Student Proper Exam Results</h1>
        </section>

        <section class="content">
          <div class="box shadow-sm">
            <div class="box-body table-responsive">

              <!-- Questions & Answers Table -->
              <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                  <tr>
                    <th style="width: 40%;">Questions</th> 
                    <th>Student Answers</th>
                    <th>Correct Answers</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): 
                    $subject = $row['subject'] ?? 'General';
                    if (!isset($subject_scores[$subject])) {
                        $subject_scores[$subject] = ['score' => 0, 'total' => 0];
                    }
                    $subject_scores[$subject]['total']++;
                ?>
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
                    <td>
                      <?php if ($row['status'] == '1'): 
                        $mc_score++;
                        $subject_scores[$subject]['score']++;
                      ?>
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
                <h4 class="fw-bold mb-3">Subject-wise Overview</h4>
                <table class="table table-bordered text-center align-middle">
                  <thead class="table-primary">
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
                        $subj_remarks = ($subj_percentage >= $passing_rate) ? "PASSED" : "FAILED";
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
                $remark_threshold = $total_questions * $passing_rate / 100;
                $computed_percentage = round(($mc_score / $total_questions) * 100, 2);
                $remarks = ($mc_score >= $remark_threshold) ? "PASSED" : "FAILED";
              ?>
              <div class="mt-4 p-4 rounded text-center bg-light shadow-sm">
                <h4 class="fw-bold mb-2">Overall Result</h4>
                <p class="fs-5 mb-1">
                  <strong>Score:</strong> <?= $mc_score ?>/<?= $total_questions ?> 
                  (<?= $computed_percentage ?>%)
                </p>
                <span class="badge <?= ($remarks=="PASSED"?"bg-success":"bg-danger") ?> fs-5 px-3 py-2">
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