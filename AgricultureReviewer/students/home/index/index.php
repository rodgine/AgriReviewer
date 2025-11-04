<?php 
include("../../header.php"); 

$user_id = $_SESSION['user_id'];

// 🔹 Fetch Recently Added Pretests
$pretestsQuery = $conn->prepare("
  SELECT t.*, COALESCE(sr.percentage, 0) AS progress
  FROM tests t
  LEFT JOIN studentresult_test sr 
    ON sr.test_id = t.test_id AND sr.student_id = ?
  ORDER BY t.test_id DESC LIMIT 4
");
$pretestsQuery->execute([$user_id]);
$pretests = $pretestsQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Fetch Available Exams (with student progress)
$examsQuery = $conn->prepare("
  SELECT e.*, COALESCE(se.percentage, 0) AS progress
  FROM examproper e
  LEFT JOIN studentresult_exams se 
    ON se.test_id = e.test_id AND se.student_id = ?
  ORDER BY e.date_time DESC LIMIT 8
");
$examsQuery->execute([$user_id]);
$exams = $examsQuery->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Define soft gradient color sets
$pretestColors = [
  ['#91e597', '#5ac46c'],
  ['#a8e6cf', '#56ab91'],
  ['#c3f7a6', '#69d07f'],
  ['#b2f7ef', '#4bd4b8'],
  ['#f7e8a6', '#f9d56e'],
  ['#d7f9a9', '#9adf7f']
];

$examColors = [
  ['#86b9f7', '#4783e8'],
  ['#a0c3f7', '#4e9ae8'],
  ['#b6b8f7', '#6b74e8'],
  ['#90c4f9', '#4f9ef7'],
  ['#c2e1f9', '#6db6f2'],
  ['#a4d3f7', '#5a9ce8']
];
?>

<style>
  .dashboard-container {
    padding: 25px;
    background: #f4f7fa;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
  }

  .welcome-card {
    background: linear-gradient(135deg, #3fa34d, #75c34e);
    color: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    margin-bottom: 40px;
  }

  .section-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #333;
    border-left: 4px solid #43b67b;
    padding-left: 10px;
  }

  .card-grid {
    margin-left: -10px;
    margin-right: -10px;
  }
  .card-grid .col-md-3, 
  .card-grid .col-sm-4, 
  .card-grid .col-xs-12 {
    padding-left: 10px;
    padding-right: 10px;
    margin-bottom: 25px;
  }

  .course-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: all 0.25s ease;
    display: block;
    color: inherit;
    text-decoration: none;
    height: 100%;
  }
  .course-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    text-decoration: none;
  }

  .course-thumb {
    height: 120px;
    text-align: center;
    padding-top: 35px;
    font-size: 40px;
    color: white;
  }

  .course-info {
    padding: 15px;
    min-height: 130px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  .course-info h5 {
    font-size: 15px;
    font-weight: 600;
    color: #2b3e50;
    margin-bottom: 6px;
  }
  .course-info p {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
  }

  .progress {
    background-color: #eee;
    height: 6px;
    border-radius: 3px;
    margin-top: 10px;
    margin-bottom: 5px;
  }
  .progress-bar {
    background: #43b67b;
  }

  .course-info small {
    color: #777;
    font-size: 12px;
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <div class="dashboard-container">
      
      <!-- Welcome Section -->
      <div class="welcome-card">
        <h2>Welcome back, <b><?php echo htmlspecialchars($_SESSION['firstname']." ".$_SESSION['lastname']); ?></b>!</h2>
        <p>Check out the latest pretests and available exams below.</p>
      </div>

      <!-- Helper Info / Guide -->
      <div class="alert border border-success" style="
        background: linear-gradient(135deg, rgba(123, 178, 85, 0.15), rgba(123, 178, 85, 0.25));
        border-left: 5px solid #7bb255;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 35px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
      ">
        <span class="glyphicon glyphicon-info-sign" style="font-size: 22px; color: #5a8e3e; margin-top: 2px;"></span>
        <div>
          <strong style="color:#4c7734;">Progress Accuracy Guide</strong><br>
          <span style="font-size: 13px; color: #333;">
            Each progress bar represents your <b>highest accuracy</b> (best score) achieved in that pre-test or exam.  
            Continue retaking to improve — higher accuracy means stronger exam readiness.
          </span>
        </div>
      </div>

      <!-- Recently Added Pretests -->
      <div class="recent-section">
        <div class="section-title">
          <span class="glyphicon glyphicon-education"></span> Recently Added Pretests
        </div>
        <div class="row card-grid">
          <?php if(count($pretests) > 0): ?>
            <?php foreach($pretests as $i => $test): 
              $progress = round($test['progress'], 0);
              $colorSet = $pretestColors[$i % count($pretestColors)];
            ?>
              <div class="col-xs-12 col-sm-6 col-md-3">
                <a href="http://localhost/OERS_New/AgricultureReviewer/students/assessments/pretest/" class="course-card">
                  <div class="course-thumb" style="background: linear-gradient(135deg, <?= $colorSet[0] ?>, <?= $colorSet[1] ?>);">
                    <span class="glyphicon glyphicon-book"></span>
                  </div>
                  <div class="course-info">
                    <div>
                      <h5><?php echo htmlspecialchars($test['test_subject']); ?></h5>
                      <p><?php echo htmlspecialchars($test['test_desc']); ?></p>
                    </div>
                    <div>
                      <div class="progress">
                        <div class="progress-bar" style="width: <?php echo $progress; ?>%;"></div>
                      </div>
                      <small><?php echo $progress; ?>% Accuracy</small>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-md-12">
              <p>No pretests available.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Available Exams -->
      <div class="exam-section" style="margin-top:50px;">
        <div class="section-title">
          <span class="glyphicon glyphicon-list-alt"></span> Available Exams
        </div>
        <div class="row card-grid">
          <?php if(count($exams) > 0): ?>
            <?php foreach($exams as $i => $exam): 
              $progress = round($exam['progress'], 0);
              $colorSet = $examColors[$i % count($examColors)];
            ?>
              <div class="col-xs-12 col-sm-6 col-md-3">
                <a href="http://localhost/OERS_New/AgricultureReviewer/students/assessments/examproper/" class="course-card">
                  <div class="course-thumb" style="background: linear-gradient(135deg, <?= $colorSet[0] ?>, <?= $colorSet[1] ?>);">
                    <span class="glyphicon glyphicon-file"></span>
                  </div>
                  <div class="course-info">
                    <div>
                      <h5><?php echo htmlspecialchars($exam['category_exam']); ?></h5>
                      <p><?php echo htmlspecialchars($exam['test_desc']); ?></p>
                      <small><b>Access Code:</b> <?php echo htmlspecialchars($exam['access_code']); ?></small><br>
                      <small><b>Until:</b> <?php echo date("M d, Y h:i A", strtotime($exam['date_expired'])); ?></small>
                    </div>
                    <div>
                      <div class="progress">
                        <div class="progress-bar" style="width: <?php echo $progress; ?>%;"></div>
                      </div>
                      <small><?php echo $progress; ?>% Accuracy</small>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-md-12">
              <p>No available exams at the moment.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include("../../footer.php"); ?>