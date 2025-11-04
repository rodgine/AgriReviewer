<?php 
include("../../header.php"); 
include("modals.php"); 

$q_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM questions WHERE q_id = ?");
$stmt->execute([$q_id]);
$row = $stmt->fetch();

$question_desc = $row['question_desc'];
$option_a = $row['option_a'];
$option_b = $row['option_b'];
$option_c = $row['option_c'];
$option_d = $row['option_d'];
$difficulty_id = $row['difficulty_id'];
$correct_answer = $row['correct_answer'];
$course = $row['Course'];
$subject = $row['subject'];
$rationale = $row['rationale'];
$image_url = $row['attachment_file'];
?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>Update Question</h1>
    <ol class="breadcrumb">
      <li><i class="fa fa-dashboard"></i> databank</li>
      <li class="active">Update</li>
    </ol>
  </section>

  <section class="content">
    <form action="btn_functions.php?action=update" method="POST">
      <div class="col-md-6">
        <div class="box">
          <div class="box-body">

            <div class="form-group">
              <label>Choose Difficulty</label>
              <select class="form-control select2" name="difficulty_id" style="width: 100%;">
                <option <?= ($difficulty_id==1) ? "selected" : "" ?> value="1">EASY</option>
                <option <?= ($difficulty_id==2) ? "selected" : "" ?> value="2">MODERATE</option>
                <option <?= ($difficulty_id==3) ? "selected" : "" ?> value="3">DIFFICULT</option>
              </select>
            </div>

            <div class="form-group">
              <label>PROGRAM/COURSE</label>
              <select name="test_desc" class="form-control select2" style="width: 100%;">
                <?php 
                  $stmt = $conn->prepare("SELECT * FROM tblcourse");
                  $stmt->execute();  
                  while($courseRow = $stmt->fetch()){
                    $selected = ($courseRow['Course'] == $course) ? "selected" : "";
                    echo "<option $selected>{$courseRow['Course']}</option>";
                  }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label>SUBJECT</label>
              <select name="test_subject" class="form-control select2" style="width: 100%;">
                <?php 
                  $stmt = $conn->prepare("SELECT * FROM tblsubject");
                  $stmt->execute();  
                  while($subRow = $stmt->fetch()){
                    $selected = ($subRow['Subject'] == $subject) ? "selected" : "";
                    echo "<option $selected>{$subRow['Subject']}</option>";
                  }
                ?>
              </select>
            </div>

            <div class="form-group">
              <label>Question</label>
              <input type="hidden" name="question_id" value="<?= $q_id ?>">
              <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($question_desc) ?></textarea>
            </div>

            <div class="form-group">
              <label>Option A</label>
              <input type="text" name="option_a" class="form-control" value="<?= htmlspecialchars($option_a) ?>">
            </div>

            <div class="form-group">
              <label>Option B</label>
              <input type="text" name="option_b" class="form-control" value="<?= htmlspecialchars($option_b) ?>">
            </div>

            <div class="form-group">
              <label>Option C</label>
              <input type="text" name="option_c" class="form-control" value="<?= htmlspecialchars($option_c) ?>">
            </div>

            <div class="form-group">
              <label>Option D</label>
              <input type="text" name="option_d" class="form-control" value="<?= htmlspecialchars($option_d) ?>">
            </div>

            <div class="form-group">
              <label>Correct Answer</label>
              <select name="answer" class="form-control select2" style="width: 100%;">
                <option <?= ($correct_answer == $option_a) ? "selected" : "" ?>>A</option>
                <option <?= ($correct_answer == $option_b) ? "selected" : "" ?>>B</option>
                <option <?= ($correct_answer == $option_c) ? "selected" : "" ?>>C</option>
                <option <?= ($correct_answer == $option_d) ? "selected" : "" ?>>D</option>
              </select>
            </div>

            <div class="form-group">
              <label>Rationale (Explanation)</label>
              <textarea name="rationale" class="form-control" rows="3" placeholder="Explain why the correct answer is right..."><?= htmlspecialchars($rationale) ?></textarea>
            </div>

            <div class="form-group">
              <label>Image URL (optional)</label>
              <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg" value="<?= htmlspecialchars($image_url) ?>">
            </div>

            <?php if (!empty($image_url)): ?>
            <div class="form-group text-center">
              <label>Current Image Preview:</label><br>
              <img src="<?= htmlspecialchars($image_url) ?>" alt="Question Image" class="img-responsive img-thumbnail" style="max-height:200px;">
            </div>
            <?php endif; ?>

            <div class="box-footer">
              <a href="index.php" class="btn btn-default">Back</a>
              <input type="submit" name="btnUpdateQuestion" value="Save changes" class="btn btn-info pull-right">
            </div>

          </div>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include("../../footer.php"); ?>