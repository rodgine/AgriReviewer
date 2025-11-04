<?php 
include("../../../connections/db-connect.php");

$id = $_SESSION['user_id']; 
$test_subject = $_POST['subject'] ?? '';
$test_desc = $_POST['course'] ?? '';

// Fetch questions for the selected course and subject
$sql = "SELECT * FROM `questions` WHERE `user_id` = ? AND `subject` = ? AND `Course` = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id, $test_subject, $test_desc]);
?>

<table class="table table-hover question-table">
  <thead>
    <tr>
      <th></th>
      <th>Question</th>
      <th>Option A</th>
      <th>Option B</th>
      <th>Option C</th>
      <th>Option D</th>
      <th>Correct</th>
      <th>Image</th>
      <th>Difficulty</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $stmt->fetch()): ?>
      <?php
        switch ($row['difficulty_id']) {
          case 1: $difficulty = "EASY"; break;
          case 2: $difficulty = "MODERATE"; break;
          case 3: $difficulty = "DIFFICULT"; break;
          default: $difficulty = "UNKNOWN";
        }
      ?>
      <tr>
        <td>
          <input 
            type="checkbox" 
            class="subject-checkbox" 
            name="q_id[<?= htmlspecialchars($row['subject']) ?>][]" 
            value="<?= $row['q_id'] ?>" 
            data-subject="<?= htmlspecialchars($row['subject']) ?>">
        </td>
        <td><?= htmlspecialchars($row['question_desc']) ?></td>
        <td><?= htmlspecialchars($row['option_a']) ?></td>
        <td><?= htmlspecialchars($row['option_b']) ?></td>
        <td><?= htmlspecialchars($row['option_c']) ?></td>
        <td><?= htmlspecialchars($row['option_d']) ?></td>
        <td><?= htmlspecialchars($row['correct_answer']) ?></td>
        <td>
          <?php if (trim($row['attachment_file']) === "files/"): ?>
            None
          <?php else: ?>
            <img src="<?= htmlspecialchars($row['attachment_file']) ?>" style="max-width: 80px;">
          <?php endif; ?>
        </td>
        <td><?= $difficulty ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<script>
$(document).ready(function () {
  const subject = <?= json_encode($test_subject) ?>;

  // Listen only to changes from this subject group
  $(`input.subject-checkbox[data-subject="${subject}"]`).on("change", function () {
    const checkedCount = $(`input.subject-checkbox[data-subject="${subject}"]:checked`).length;
    const allowed = parseInt($(`select[name="num_questions[${subject}]"]`).val());

    if (checkedCount > allowed) {
      alert("You have selected more questions than allowed for this subject.");
      $(this).prop("checked", false);
    }
  });
});
</script>