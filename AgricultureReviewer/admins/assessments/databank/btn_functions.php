<?php 
$action = isset($_GET['action']) ? $_GET['action'] : "";

switch ($action) {
  case 'add':
    doAddQuestion();
    break;
  case 'update':
    doUpdateQuestion();
    break;
  case 'pretest':
    doPreTest();
    break;
  case 'properexam':
    doProperExam();
    break;
  case 'remove':
    doRemoved();
    break;
  default:
    break;
}

function doAddQuestion(){
  include("../../../connections/db-connect.php");
  $user_id = $_SESSION['user_id'];  

  // ADDING OF QUESTIONS 
  if(isset($_REQUEST['btnAddQuestion'])){

    $description = $_REQUEST['description'];
    $option_a = $_REQUEST['option_a'];
    $option_b = $_REQUEST['option_b'];
    $option_c = $_REQUEST['option_c'];
    $option_d = $_REQUEST['option_d'];
    $difficulty_id = $_REQUEST['difficulty_id'];
    $subject = $_REQUEST['test_subject'];
    $course = $_REQUEST['test_desc'];
    $answerLetter = $_REQUEST['answer'];
    $rationale = !empty($_REQUEST['rationale']) ? $_REQUEST['rationale'] : null;
    $image_url = !empty($_REQUEST['image_url']) ? $_REQUEST['image_url'] : null;

    // Determine actual correct answer text
    switch ($answerLetter) {
      case 'A': $answer = $option_a; break;
      case 'B': $answer = $option_b; break;
      case 'C': $answer = $option_c; break;
      case 'D': $answer = $option_d; break;
      default:  $answer = $option_a; break;
    }

    // Insert new question
    $stmt = $conn->prepare("
      INSERT INTO questions 
      (difficulty_id, question_desc, option_a, option_b, option_c, option_d, correct_answer, user_id, attachment_file, `subject`, `Course`, rationale)
      VALUES 
      (:difficulty_id, :description, :option_a, :option_b, :option_c, :option_d, :answer, :user_id, :attachment_file, :subject, :course, :rationale)
    ");
    $stmt->execute([
      ':difficulty_id' => $difficulty_id,
      ':description' => $description,
      ':option_a' => $option_a,
      ':option_b' => $option_b,
      ':option_c' => $option_c,
      ':option_d' => $option_d,
      ':answer' => $answer,
      ':user_id' => $user_id,
      ':attachment_file' => $image_url,
      ':subject' => $subject,
      ':course' => $course,
      ':rationale' => $rationale
    ]);

    echo '<script>window.location="index.php"</script>';
  }
}

function doUpdateQuestion(){
  include("../../../connections/db-connect.php");
  $user_id = $_SESSION['user_id'];   

  $q_id = $_POST['question_id'];
  $description = $_POST['description'];
  $option_a = $_POST['option_a'];
  $option_b = $_POST['option_b'];
  $option_c = $_POST['option_c'];
  $option_d = $_POST['option_d'];
  $difficulty_id = $_POST['difficulty_id'];
  $subject = $_POST['test_subject'];
  $course = $_POST['test_desc'];
  $answerLetter = $_POST['answer'];
  $rationale = !empty($_POST['rationale']) ? $_POST['rationale'] : null;
  $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : null;

  // Determine actual correct answer
  switch ($answerLetter) {
    case 'A': $answer = $option_a; break;
    case 'B': $answer = $option_b; break;
    case 'C': $answer = $option_c; break;
    case 'D': $answer = $option_d; break;
    default:  $answer = $option_a; break;
  }

  // Update question record
  $stmt = $conn->prepare("
    UPDATE questions SET 
      question_desc = :description,
      option_a = :option_a,
      option_b = :option_b,
      option_c = :option_c,
      option_d = :option_d,
      difficulty_id = :difficulty_id,
      correct_answer = :answer,
      Course = :course,
      subject = :subject,
      rationale = :rationale,
      attachment_file = :attachment_file
    WHERE q_id = :q_id
  ");

  $stmt->execute([
    ':description' => $description,
    ':option_a' => $option_a,
    ':option_b' => $option_b,
    ':option_c' => $option_c,
    ':option_d' => $option_d,
    ':difficulty_id' => $difficulty_id,
    ':answer' => $answer,
    ':course' => $course,
    ':subject' => $subject,
    ':rationale' => $rationale,
    ':attachment_file' => $image_url,
    ':q_id' => $q_id
  ]);

  echo '<script>alert("Question successfully updated!")</script>';
  echo '<script>window.location="index.php"</script>';
}

function doPreTest(){
  include("../../../connections/db-connect.php");
  $user_id = $_SESSION['user_id'];   
  $q_id = $_POST['q_id'];
  $test_id = $_POST['test_id'];

  $sql = "SELECT COUNT(*) as total 
          FROM questions q 
          JOIN tblprequestion p ON q.q_id = p.q_id 
          WHERE p.test_id = '$test_id'";
  $stmt = $conn->prepare($sql);
  $stmt->execute();  
  $row = $stmt->fetch();
  $num_test1 = $row['total'];

  $stmt = $conn->prepare("SELECT * FROM tests WHERE test_id = '$test_id' AND user_id = '$user_id'");
  $stmt->execute();   
  $row = $stmt->fetch();
  $num_test2 = $row['total_questions'];

  if ($num_test1 >= $num_test2) {
    echo '<script>alert("Questions already reached the limit for this test.")</script>';
    echo '<script>window.location="index.php"</script>';
  } else {
    $sql = "INSERT INTO tblprequestion (q_id, test_id) VALUES ('$q_id','$test_id')";
    if($conn->exec($sql)){
      echo '<script>alert("Question added to pre-test!")</script>';
      echo '<script>window.location="index.php"</script>';
    }
  }
}

function doProperExam(){
  include("../../../connections/db-connect.php");
  $user_id = $_SESSION['user_id'];   
  $q_id = $_POST['q_id'];
  $access_code = $_POST['access_code'];

  $sql = "SELECT COUNT(*) as total 
          FROM questions q 
          JOIN tblexamquestion e ON q.q_id = e.q_id 
          WHERE e.access_code = '$access_code'";
  $stmt = $conn->prepare($sql);
  $stmt->execute();  
  $row = $stmt->fetch();
  $num_test1 = $row['total'];

  $stmt = $conn->prepare("SELECT * FROM examproper WHERE access_code = '$access_code' AND user_id = '$user_id'");
  $stmt->execute();   
  $row = $stmt->fetch();
  $num_test2 = $row['total_questions'];
  
  if ($num_test1 >= $num_test2) {
    echo '<script>alert("Questions already reached the limit for this exam.")</script>';
    echo '<script>window.location="index.php"</script>';
  } else {
    $sql = "INSERT INTO tblexamquestion (q_id, access_code) VALUES ('$q_id','$access_code')";
    if($conn->exec($sql)){
      echo '<script>alert("Question added to proper exam!")</script>';
      echo '<script>window.location="index.php"</script>';
    }
  }
}

function doRemoved(){
  include("../../../connections/db-connect.php");
  $q_id = $_GET['id']; 

  $sql = "DELETE FROM questions WHERE q_id = '$q_id'";
  if($conn->exec($sql)){
    $conn->exec("DELETE FROM tblprequestion WHERE q_id = '$q_id'");
    echo '<script>alert("Question successfully deleted!")</script>';
    echo '<script>window.location="index.php"</script>';
  }
}
?>