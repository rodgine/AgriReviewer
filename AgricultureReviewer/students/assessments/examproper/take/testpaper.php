<?php 
include("../../../../connections/db-connect.php");
include("function.php");

if (!isset($_SESSION['user_id']) || !isset($_SESSION['test_id']) || empty($_SESSION['gcCart'])) {
  echo '<script>window.location="../index.php"</script>';
  exit;
}

$test_id = $_SESSION['test_id'];
$user_id = $_SESSION['user_id'];

// Load subjects
$stmtSubjects = $conn->prepare("SELECT DISTINCT subject FROM tblexamquestion WHERE access_code = (SELECT access_code FROM examproper WHERE test_id = ?)");
$stmtSubjects->execute([$test_id]);
$subjects = $stmtSubjects->fetchAll(PDO::FETCH_COLUMN);
$total_parts = count($subjects);

// Current part
$part = isset($_GET['part']) ? (int)$_GET['part'] : 1;
$subject = $subjects[$part - 1] ?? null;
if (!$subject) exit("<p>Invalid part.</p>");

// Load questions for this part
$stmt = $conn->prepare("
  SELECT Q.* 
  FROM tblexamquestion EQ 
  JOIN questions Q ON EQ.q_id = Q.q_id 
  WHERE EQ.access_code = (SELECT access_code FROM examproper WHERE test_id = ?) 
  AND EQ.subject = ?
");
$stmt->execute([$test_id, $subject]);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Part <?= $part ?> - <?= htmlspecialchars($subject) ?></title>
  <link rel="stylesheet" href="../../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600;700&display=swap");

    body {
        font-family: "Poppins", sans-serif;
        color: black;
        background-color: white;
        letter-spacing: 0.5px;
        font-size: 20px; 
    }

    @media (min-width: 768px) {
        body {
            font-size: 22px; /* Tablet & small laptop */
        }
    }

    @media (min-width: 1200px) {
        body {
            font-size: 24px; /* Large desktop */
        }
    }

    .container.exam_form {
        max-width: 1800px; 
        margin-top: 20px;
        padding-left: 20px;
        padding-right: 20px;
    }

    .exam-header {
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }
    .exam-header h4, .exam-header h5 {
        margin: 0;
        font-size: 0.8em;
    }

    .exam-meta {
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .question {
        margin-bottom: 30px;
    }

    .question p {
        margin-bottom: 5px;
        font-size: 1.2em;
    }

    .part-title{
      font-size: 1em;
    }

    .option {
        margin-left: 20px;
        font-size: 1.1em;
    }

    .stretch img {
        max-width: 100%;
        max-height: 200px;
    }

    .timer {
        float: right;
        font-weight: bold;
        color: red;
        font-size: 40px;
        margin-top: -50px;
    }

    .part-title {
        margin-bottom: 20px;
        border-bottom: 1px dashed #999;
        padding-bottom: 5px;
    }

    .stretch {
      width: 150px;
      height: 150px;
      overflow: hidden;
      border: 1px solid #ccc;
      background: #f9f9f9;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 0px;
      margin-bottom: -10px;
    }

    .stretch img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .btn {
        font-size: 1.1em;
        padding: 10px 20px;
    }

    /* Make sure buttons and layout adapt on smaller screens */
    @media (max-width: 767px) {
        .timer {
            float: none;
            font-size: 30px;
            margin-top: 0;
            text-align: center;
        }
        .exam-header img {
            height: 60px;
        }
        .question {
            font-size: 1em;
        }
    }

    .swal2-title-regular {
        font-size: 2rem !important;
    }

    .swal2-popup-regular {
        font-size: 1.5rem !important;
    }

    .swal2-confirm-regular {
        font-size: 1.5rem !important;
        padding: 0.5em 1.5em !important;
    }
    .ans_radio {
    transform: scale(1.5); 
  }
  </style>
</head>
<body>

<div class="container exam_form">
  <div class="exam-header">
    <img src="/agriculturereviewer/img/csulogo.png" height="80" style="float:left;">
    <img src="/agriculturereviewer/img/agri.png" height="80" style="float:right;">
    <h4 class="fw-bold">Republic of the Philippines</h4>
    <h5>DEPARTMENT OF AGRICULTURE – Region II</h5>
    <h4>CAGAYAN STATE UNIVERSITY - Gonzaga Campus</h4>
    <h5>Flourishing, Gonzaga, Cagayan</h5>
    <h5>Board Test Examination</h5>
  </div>
  <div class="text-center">
    <h2 style="margin-top: 15px;">PART <?= $part ?> – <?= htmlspecialchars($subject) ?></h2>
  </div>
  <div class="exam-meta row">
    <div class="col-md-6">
      <strong>Name:</strong> <?= $_SESSION['firstname'] . " " . $_SESSION['lastname'] ?>
    </div>
  </div>
  <div class="timer" id="response"></div>
  <h5 class="part-title">Directions: Read each item carefully. Choose the best answer and click your choice.</h5>
  <form method="POST">
    <?php foreach ($questions as $index => $q): 
      $qid = $q['q_id'];
      $ans = $_SESSION['gcCart'][$qid]['answer'] ?? '';
    ?>
    
    <div class="question">
      <!-- Row 1: Question Text -->
      <div class="row">
        <div class="col-12">
          <p class="question-text">
            <strong><?= ($index + 1) ?>. <?= htmlspecialchars($q['question_desc']) ?></strong>
          </p>
        </div>
      </div>

      <!-- Row 2: Options + Image -->
      <div class="row">
        <!-- Options -->
        <div class="col-md-8 col-sm-12">
          <?php foreach (['a', 'b', 'c', 'd'] as $opt): 
            $val = $q["option_$opt"];
            $checked = ($ans === $val) ? "checked" : "";
          ?>
            <p class="option">
               <input type="radio"
                    class="ans_radio"
                    name="a<?= $qid ?>"
                    id="<?= $opt . $qid ?>"
                    value="<?= htmlspecialchars($val) ?>"
                    data-id="<?= $qid ?>"
                    <?= $checked ?>>
                    <?= strtoupper($opt) ?>)
              <?= htmlspecialchars($val) ?>
            </p>
              

          <?php endforeach; ?>
        </div>

        <!-- Image (if available) -->
        <?php if (trim($q['attachment_file']) !== "files/"): ?>
          <div class="col-md-4 col-sm-12 text-center">
            <div class="image-wrapper">
              <img src="../../../../admins/assessments/databank/<?= htmlspecialchars($q['attachment_file']) ?>" alt="Question Image" class="img-fluid" width="300" height="200">
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <?php endforeach; ?>

    <div class="text-center">
      <?php if ($part === 1 && $total_parts === 1): ?>
        <a class="btn btn-success" href="process_score.php">Submit</a>
      <?php elseif ($part === 1): ?>
        <a class="btn btn-primary" href="testpaper.php?part=<?= $part + 1 ?>">Next</a>
      <?php elseif ($part < $total_parts): ?>
        <a class="btn btn-primary" href="testpaper.php?part=<?= $part - 1 ?>">Previous</a>
        <a class="btn btn-primary" href="testpaper.php?part=<?= $part + 1 ?>">Next</a>
      <?php elseif ($part === $total_parts): ?>
        <a class="btn btn-primary" href="testpaper.php?part=<?= $part - 1 ?>">Previous</a>
        <a class="btn btn-success" href="process_score.php">Submit</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<script src="../../../../bower_components/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  setInterval(function() {
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.open("GET", "response.php", false);
    xmlhttp.send(null);
    document.getElementById("response").innerHTML = xmlhttp.responseText;
  }, 1000);

  $(document).on("click", ".ans_radio", function() {
    var id = $(this).data('id');
    var answer = $("input[name='a" + id + "']:checked").val();
    $.post("proccess_answer.php", { ID: id, ANSWER: answer });
  });

  // Disable right click
  document.addEventListener('contextmenu', function(e) {
      e.preventDefault();
  }, false);

  // Disable common copy shortcuts
  document.addEventListener('keydown', function(e) {
      // Block Ctrl+C, Ctrl+X, Ctrl+U (View source), Ctrl+S (Save)
      if (e.ctrlKey && ['c', 'x', 'u', 's'].includes(e.key.toLowerCase())) {
          e.preventDefault();
      }
      // Block Print Screen (PrtSc)
      if (e.key === 'PrintScreen') {
          navigator.clipboard.writeText('');
          alert('Screenshots are disabled!');
      }
  });

  // Regular-sized SweetAlert2 style
  const swalStyles = {
      width: '400px', // standard width
      padding: '1.5em', // moderate padding
      customClass: {
          title: 'swal2-title-regular',
          popup: 'swal2-popup-regular',
          confirmButton: 'swal2-confirm-regular'
      }
  };

  // Detect text selection
  document.addEventListener('selectstart', function(e) {
      e.preventDefault();
      Swal.fire({
          icon: 'warning',
          title: 'Copying is not allowed!',
          text: 'Highlighting and copying the exam questions is prohibited.',
          confirmButtonColor: '#d33',
          confirmButtonText: 'OK',
          ...swalStyles
      });
  }, false);

  // Detect copy event (Ctrl+C, right-click > copy)
  document.addEventListener('copy', function(e) {
      e.preventDefault();
      Swal.fire({
          icon: 'error',
          title: 'Copy action blocked!',
          text: 'You cannot copy the exam content.',
          confirmButtonColor: '#d33',
          confirmButtonText: 'OK',
          ...swalStyles
      });
  }, false);

  // Disable right-click
  document.addEventListener('contextmenu', function(e) {
      e.preventDefault();
      Swal.fire({
          icon: 'info',
          title: 'Right-click disabled',
          text: 'Right-click is disabled during the exam.',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'OK',
          ...swalStyles
      });
  }, false);

  // Block common shortcuts like Ctrl+U, Ctrl+S, Ctrl+X, Ctrl+C + Alt + Tab
  document.addEventListener('keydown', function(e) {
      const blockedCtrlKeys = ['u', 's', 'x', 'c'];
      
      if (
          (e.ctrlKey && blockedCtrlKeys.includes(e.key.toLowerCase())) || // Ctrl+U, Ctrl+S, Ctrl+X, Ctrl+C
          e.key.toLowerCase() === 'alt' ||  // ALT key
          e.key.toLowerCase() === 'tab'     // TAB key
      ) {
          e.preventDefault();
          Swal.fire({
              icon: 'warning',
              title: 'Action not allowed',
              text: 'This key action is disabled during the exam.',
              confirmButtonColor: '#d33',
              confirmButtonText: 'OK',
              ...swalStyles
          });
      }
  });
</script>



<script>
function expireExam() {
  // alert("You left the exam window! Your exam is now expired.");
  window.location.href = "exam_expired.php"; // redirect to expired page
}

// Track safe navigation inside exam
window.examNavigating = false;

// Mark navigation as safe when clicking exam links
document.querySelectorAll("a.btn").forEach(function(btn) {
  btn.addEventListener("click", function() {
    window.examNavigating = true;
  });
});

// --- Detect tab switching or minimizing ---
document.addEventListener("visibilitychange", function() {
  if (document.hidden && !window.examNavigating) {
    expireExam(); // expire only if NOT navigating within exam
  }
});

// --- Detect window losing focus (switching apps, taskbar click, etc.) ---
window.addEventListener("blur", function() {
  if (!window.examNavigating) {
    expireExam();
  }
});
</script>
</body>
</html>
