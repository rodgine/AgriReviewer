<?php
include("../../../../connections/db-connect.php");
include("function.php");

$lettersArr = array(
  "A", "B", "C", "D", "E","F", "G", "H", "I", "J",
  "K", "L", "M", "N", "O","P", "Q", "R", "S", "T",
  "U", "V", "W", "X", "Y","Z", "1", "2", "3", "4",
  "5", "6", "7", "8", "9"
);
$tempArr = array();
$accesscode = "";
for ($i = 0; $i < 6; $i++) {
  $randNum = (rand(0, 33));
  $tempArr[$i] = $lettersArr[$randNum];
  $accesscode .= $tempArr[$i];
}

if (!empty($_SESSION['gcCart'])) {   
  $test_id = $_SESSION['test_id'];
  $user_id = $_SESSION['user_id'];

  $count_cart = count($_SESSION['gcCart']); 
  $total_score = 0;

  for ($i = 0; $i < $count_cart; $i++) { 
    $q_id = $_SESSION['gcCart'][$i]['q_id'];
    $student_answer = $_SESSION['gcCart'][$i]['answer'];

    // Check if answer is correct
    $question_retrieve = $conn->prepare("SELECT * FROM questions 
      WHERE q_id = :q_id AND correct_answer = :student_answer");
    $question_retrieve->execute([':q_id' => $q_id, ':student_answer' => $student_answer]);

    $score = ($question_retrieve->rowCount() > 0) ? 1 : 0;
    $total_score += $score;

    // Insert per question record
    $sql = "INSERT INTO `studentdata_tests`
      (`test_id`, `q_id`, `answer`, `status`, `student_id`, `ID_PERTAKE`)
      VALUES (:test_id, :q_id, :answer, :status, :student_id, :accesscode)";
    $result = $conn->prepare($sql);
    $result->execute([
      ':test_id' => $test_id,
      ':q_id' => $q_id,
      ':answer' => $student_answer,
      ':status' => $score,
      ':student_id' => $user_id,
      ':accesscode' => $accesscode
    ]);
  }

  // ✅ Compute results for studentresult_test
  $percentage = ($count_cart > 0) ? round(($total_score / $count_cart) * 100, 2) : 0;
  $remarks = ($percentage >= 75) ? 'PASSED' : 'FAILED';
  $date_taken = date('M, d Y');

  // ✅ Insert into studentresult_test
  $insert_result = $conn->prepare("INSERT INTO `studentresult_test`
    (`student_id`, `test_id`, `score`, `percentage`, `remarks`, `date_taken`)
    VALUES (:student_id, :test_id, :score, :percentage, :remarks, :date_taken)");
  $insert_result->execute([
    ':student_id' => $user_id,
    ':test_id' => $test_id,
    ':score' => $total_score,
    ':percentage' => $percentage,
    ':remarks' => $remarks,
    ':date_taken' => $date_taken
  ]);
}
?>

<script type="text/javascript">
  window.location = "testpaper-result.php?id=<?php echo $accesscode; ?>";
</script>