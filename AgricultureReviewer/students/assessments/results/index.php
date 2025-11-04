<?php 
  include("../../header.php"); 

  $user_id = $_SESSION['user_id'];

  // Fetch Exam Results
  $examStmt = $conn->prepare("
    SELECT 
      E.test_desc AS description,
      E.category_exam AS subject,
      SRE.score,
      SRE.percentage,
      SRE.remarks,
      SRE.date_taken,
      'Exam' AS type,
      SRE.test_id
    FROM studentresult_exams AS SRE
    JOIN examproper AS E ON SRE.test_id = E.test_id
    JOIN users AS U ON U.user_id = SRE.student_id
    WHERE U.user_id = ?
  ");

  // Fetch latest Pre-test Results per test
  $pretestStmt = $conn->prepare("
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
      AND SRT.date_taken = (
        SELECT MAX(sr2.date_taken)
        FROM studentresult_test AS sr2
        WHERE sr2.test_id = SRT.test_id
        AND sr2.student_id = SRT.student_id
      )
    ORDER BY SRT.date_taken DESC
  ");

  $examStmt->execute([$user_id]);
  $pretestStmt->execute([$user_id]);

  $examResults = $examStmt->fetchAll(PDO::FETCH_ASSOC);
  $pretestResults = $pretestStmt->fetchAll(PDO::FETCH_ASSOC);

  // Merge both sets of results
  $results = array_merge($pretestResults, $examResults);

  // Sort by type or date if needed (optional)
  usort($results, function($a, $b) {
    return strcmp($a['type'], $b['type']);
  });
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Manage
      <i><small>Test Results</small></i>
    </h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">All Test Results</h3>
      </div>

      <div class="box-body table-responsive no-padding">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Type</th>
              <th>Course/Program</th>
              <th>Subject</th>
              <th>Score</th>
              <th>Percentage</th>
              <th>Remarks</th>
              <th>Date Taken</th>
              <th>Manage</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($results) > 0): ?>
              <?php foreach ($results as $row): ?>
                <tr>
                  <td><span class="label label-<?php echo $row['type'] == 'Exam' ? 'primary' : 'success'; ?>">
                    <?php echo $row['type']; ?>
                  </span></td>
                  <td><?php echo htmlspecialchars($row['description']); ?></td>
                  <td><?php echo htmlspecialchars($row['subject']); ?></td>
                  <td><?php echo htmlspecialchars($row['score']); ?></td>
                  <td><?php echo htmlspecialchars($row['percentage']); ?> %</td>
                  <td><?php echo htmlspecialchars($row['remarks']); ?></td>
                  <td><?php echo htmlspecialchars($row['date_taken']); ?></td>
                  <td>
                    <?php if ($row['type'] == 'Exam'): ?>
                      <a href="studentresult-view.php?test_id=<?php echo $row['test_id']; ?>&percentage=<?php echo $row['percentage']; ?>" class="btn btn-xs btn-info">
                        View
                      </a>
                    <?php else: ?>
                      <a href="studentresult-view2.php?test_id=<?php echo $row['test_id']; ?>" class="btn btn-xs btn-success">
                        Review
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">No results found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="box-footer text-muted">
        Showing <?php echo count($results); ?> record(s)
      </div>
    </div>
  </section>
</div>

<?php include("../../footer.php"); ?>
