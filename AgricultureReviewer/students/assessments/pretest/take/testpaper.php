<?php 
include("../../../../connections/db-connect.php");
include("function.php");

if (empty($_SESSION['gcCart'])) { 
  echo '<script>window.location="../index.php"</script>';
}
$id = $_SESSION['test_id'];
$user_id = $_SESSION['user_id'];

$limit = 1; 
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Exam | Agriculture Reviewer</title>
  <link rel="stylesheet" href="../../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600">
  <style type="text/css">
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6f9;
      color: #333;
      padding-bottom: 30px;
    }
    .container-timer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 10px;
      font-size: 18px;
      font-weight: 600;
      letter-spacing: 0.5px;
      border-bottom: 3px solid #1abc9c;
    }
    .exam-header {
      background: #fff;
      border-radius: 6px;
      padding: 20px;
      margin-top: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .exam-header h3 {
      margin: 0;
      font-weight: 600;
    }
    .exam-header small {
      color: #777;
    }
    .question-card {
      background: #fff;
      border-radius: 6px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-top: 20px;
    }
    .question-card p {
      font-size: 16px;
    }
    .ans_radio {
      transform: scale(1.3);
      margin-right: 6px;
      vertical-align: middle;
    }
    .stretch img {
      width: 100%;
      border-radius: 5px;
      border: 1px solid #ddd;
      margin-top: 10px;
    }
    .nav-buttons {
      margin-top: 25px;
      text-align: center;
    }
    .btn {
      padding: 10px 20px;
      font-size: 15px;
      border-radius: 4px;
    }
    .btn-primary {
      background-color: #3498db;
      border-color: #2980b9;
    }
    .btn-primary:hover {
      background-color: #2980b9;
    }
    .info-label {
      font-weight: 600;
      color: #555;
    }
    .glyphicon {
      margin-right: 6px;
    }
  </style>
</head>
<body>

<div class="container-timer">
  <span class="glyphicon glyphicon-time"></span> <span id="response"></span>
</div>

<div class="container">

  <div class="exam-header">
    <div class="row">
      <div class="col-md-8">
        <h3><span class="glyphicon glyphicon-education"></span> Agriculture Pre-Test</h3>
        <p><span class="info-label">Name:</span> <?= $_SESSION['firstname']." ".$_SESSION['lastname'] ?></p>
        <p><span class="info-label">Student ID:</span> <?= $user_id ?></p>
      </div>
      <div class="col-md-4 text-right hidden-xs">
        <img src="../../../../img/logo.png" width="100" alt="Logo">
      </div>
    </div>
  </div>

  <form action="" method="POST">
  <?php 
  if (!empty($_SESSION['gcCart'])) {   
    $count_cart = count($_SESSION['gcCart']); 
    $row = $page - 1;

    $qid = $_SESSION['gcCart'][$row]['q_id'];
    $ans = $_SESSION['gcCart'][$row]['answer'];

    $stmt = $conn->prepare("SELECT * FROM questions WHERE q_id = ?");
    $stmt->execute([$qid]);

    while ($row = $stmt->fetch()) {
  ?>
    <div class="question-card row">
      <div class="col-md-8">
        <p><strong>Q<?= $page ?>:</strong> <?= htmlspecialchars($row['question_desc']); ?></p>

        <p><label><input <?= ($row['option_a']==$ans)? "checked" : "" ?> type="radio" class="ans_radio" value="<?= $row['option_a'];?>" data-id="<?= $row['q_id'];?>" id="a<?= $row['q_id'];?>" name="a<?= $row['q_id'];?>"> a) <?= $row['option_a'];?></label></p>
        <p><label><input <?= ($row['option_b']==$ans)? "checked" : "" ?> type="radio" class="ans_radio" value="<?= $row['option_b'];?>" data-id="<?= $row['q_id'];?>" id="b<?= $row['q_id'];?>" name="a<?= $row['q_id'];?>"> b) <?= $row['option_b'];?></label></p>
        <p><label><input <?= ($row['option_c']==$ans)? "checked" : "" ?> type="radio" class="ans_radio" value="<?= $row['option_c'];?>" data-id="<?= $row['q_id'];?>" id="c<?= $row['q_id'];?>" name="a<?= $row['q_id'];?>"> c) <?= $row['option_c'];?></label></p>
        <p><label><input <?= ($row['option_d']==$ans)? "checked" : "" ?> type="radio" class="ans_radio" value="<?= $row['option_d'];?>" data-id="<?= $row['q_id'];?>" id="d<?= $row['q_id'];?>" name="a<?= $row['q_id'];?>"> d) <?= $row['option_d'];?></label></p>
      </div>

      <div class="col-md-4">
        <div class="stretch text-center">
          <?php if (!empty($row['attachment_file'])): ?>
            <img src="<?= $row['attachment_file']; ?>" alt="Question Image">
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php 
    }
  ?>

  <div class="nav-buttons">
    <?php 
      $total_records = $count_cart;
      if ($total_records == 1) {
        echo '<a class="btn btn-success" href="process_score.php"><span class="glyphicon glyphicon-send"></span> Submit</a>';
      } elseif ($page == 1) {
        echo '<a class="btn btn-primary pull-right" href="testpaper.php?page='.($page + 1).'"><span class="glyphicon glyphicon-chevron-right"></span> Next</a>';
      } elseif ($page > 1 && $page < $total_records) {
        echo '<a class="btn btn-default" href="testpaper.php?page='.($page - 1).'"><span class="glyphicon glyphicon-chevron-left"></span> Previous</a>';
        echo '<a class="btn btn-primary pull-right" href="testpaper.php?page='.($page + 1).'"><span class="glyphicon glyphicon-chevron-right"></span> Next</a>';
      } elseif ($page == $total_records) {
        echo '<a class="btn btn-default" href="testpaper.php?page='.($page - 1).'"><span class="glyphicon glyphicon-chevron-left"></span> Previous</a>';
        echo '<a class="btn btn-success pull-right" href="process_score.php"><span class="glyphicon glyphicon-send"></span> Submit</a>';
      }
    ?>
  </div>
  <?php } ?>
  </form>
</div>

<script type="text/javascript">
setInterval(function() {
  var xmlhttp = new XMLHttpRequest();
  xmlhttp.open("GET", "response.php", false);
  xmlhttp.send(null);
  document.getElementById("response").innerHTML = xmlhttp.responseText;
}, 1000);
</script>

<script src="../../../../bower_components/jquery/dist/jquery.min.js"></script>
<script src="../../../../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script type="text/javascript">
$(document).on("click",".ans_radio", function(){
  var id = $(this).data('id');
  var answer = $(this).val();
  $.ajax({
    type:"POST",
    url: "proccess_answer.php",
    dataType: "text",
    data:{ID:id,ANSWER:answer},
    success: function(data){}
  });
});
</script>

</body>
</html>