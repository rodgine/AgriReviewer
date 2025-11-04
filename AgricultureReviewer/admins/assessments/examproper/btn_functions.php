<?php 
$action = isset($_GET['action']) ? $_GET['action'] : "";

switch ($action) {
  case 'remove':
    doRemoveQuestion();
    break;
  case 'addtest':
    doAddTest();
    break;
  case 'updatetest':
    doUpdateTest();
    break;
  default:
    break;
}

function doAddTest(){
  include("../../../connections/db-connect.php");
  session_start();
  $user_id = $_SESSION['user_id'];

  if(isset($_POST['btnAddTest'])){
    $test_desc     = $_POST['test_desc'];
    $passing_rate  = $_POST['passing_rate'];
    $time_limit    = $_POST['time_limit'];
    $accesscode    = $_POST['access_code'];

    // Optional values (defaulted if not passed)
    $category_exam = $_POST['category_exam'] ?? 'All Subjects';
    $date_time     = $_POST['date_time'] ?? date('Y-m-d H:i:s');
    $date_expired  = $_POST['date_expired'] ?? date('Y-m-d H:i:s', strtotime('+1 year'));
    $semester      = $_POST['semester'] ?? '1ST SEMESTER'; // default to 1ST SEM

    // Calculate total selected questions from all parts
    $total_questions = 0;
    foreach ($_POST['q_id'] ?? [] as $q_ids) {
      $total_questions += count($q_ids);
    }

    // Save exam master (with Semester added)
    $stmt = $conn->prepare("INSERT INTO examproper 
      (user_id, total_questions, passing_rate, time_limit, access_code, test_desc, category_exam, date_time, date_expired, Semester) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
      $user_id, $total_questions, $passing_rate, $time_limit,
      $accesscode, $test_desc, $category_exam, $date_time, $date_expired, $semester
    ]);

    // Save questions per subject
    $q_data = $_POST['q_id'] ?? [];
    $inserted_count = 0;

    foreach ($q_data as $subject => $q_ids) {
      foreach ($q_ids as $q_id) {
        $check = $conn->prepare("SELECT COUNT(*) FROM tblexamquestion WHERE q_id = ? AND access_code = ?");
        $check->execute([$q_id, $accesscode]);

        if ($check->fetchColumn() == 0) {
          $insert = $conn->prepare("INSERT INTO tblexamquestion (q_id, subject, access_code) VALUES (?, ?, ?)");
          $insert->execute([$q_id, $subject, $accesscode]);
          $inserted_count++;
        }
      }
    }

    if ($inserted_count >= $total_questions) {
      header("location: index.php");
    } else {
      echo '<script>alert("Only '.$inserted_count.' questions inserted. Less than total required.")</script>';
      echo '<script>window.location="index.php"</script>';
    }
  }
}

function doUpdateTest(){
  include("../../../connections/db-connect.php"); 
  session_start();
  $user_id = $_SESSION['user_id'];

  if(isset($_POST['btnUpdateExam'])){
    $access_code = $_POST['access_code'];
    $description = $_POST['description'];
    $passing_rate = $_POST['passing_rate'];
    $total_questions = $_POST['total_questions'];
    $time_limit = $_POST['time_limit'];

    $stmt = $conn->prepare("UPDATE examproper SET 
      test_desc = ?, total_questions = ?, passing_rate = ?, time_limit = ?
      WHERE access_code = ?");
    $stmt->execute([$description, $total_questions, $passing_rate, $time_limit, $access_code]);

    header("location: index.php");
  }
}

function doRemoveQuestion(){
  include("../../../connections/db-connect.php"); 
  $q_id = $_GET['id'];
  $accesscode = $_GET['code'];

  $stmt = $conn->prepare("DELETE FROM tblexamquestion WHERE q_id = ? AND access_code = ?");
  if($stmt->execute([$q_id, $accesscode])){
    header("location: questions-view.php?id=" . $accesscode);
  }
}
?>
