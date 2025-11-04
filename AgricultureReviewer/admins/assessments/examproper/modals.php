<?php 
// Generate unique access code
$repeat = 1;
do {
  $lettersArr = array_merge(range('A', 'Z'), range(1, 9));
  $accesscode = '';
  for ($i = 0; $i < 6; $i++) {
    $accesscode .= $lettersArr[rand(0, count($lettersArr) - 1)];
  }

  $stmt = $conn->prepare("SELECT * FROM examproper WHERE access_code = ?");
  $stmt->execute([$accesscode]);

  if ($stmt->rowCount() == 0) $repeat = 0;
} while ($repeat > 0);

// Fetch courses and subjects
$courseStmt = $conn->prepare("SELECT * FROM tblcourse");
$courseStmt->execute();
$courses = $courseStmt->fetchAll();

$subjectStmt = $conn->prepare("SELECT * FROM tblsubject");
$subjectStmt->execute();
$subjects = $subjectStmt->fetchAll();
?>

<form action="btn_functions.php?action=addtest" method="POST" onsubmit="return validate_question()">
  <div class="modal fade" id="modal-addTest">
    <div class="modal-dialog" style="width: 80%;">
      <div class="modal-content">
        <div class="modal-header"><h4>Create New Exam</h4></div>
        <div class="modal-body">

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Access Code</label>
                <input type="text" name="access_code" class="form-control" value="<?php echo $accesscode; ?>" readonly>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Passing Rate</label>
                <select name="passing_rate" class="form-control">
                  <?php for ($i = 100; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?>%</option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Program/Course</label>
                <select name="test_desc" id="test_desc" class="form-control">
                  <?php foreach ($courses as $course): ?>
                    <option><?= htmlspecialchars($course['Course']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <!-- NEW SEMESTER DROPDOWN (hidden) -->
            <div class="col-md-6" style="display: none;">
              <div class="form-group">
                <label>Semester</label>
                <select name="Semester" class="form-control" required>
                  <option value="1ST SEMESTER">1ST SEMESTER</option>
                  <option value="2ND SEMESTER">2ND SEMESTER</option>
                </select>
              </div>
            </div>
            <!-- END SEMESTER -->

            <div class="col-md-6">
              <div class="form-group">
                <label>Time Limit</label>
                <select name="time_limit" class="form-control">
                  <?php for ($i = 60; $i <= 600; $i += 10): ?>
                    <option value="<?= $i ?>"><?= $i ?> minutes</option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Date Created</label>
                <input type="datetime-local" name="date_time" class="form-control">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Date Expired</label>
                <input type="datetime-local" name="date_expired" class="form-control">
              </div>
            </div>
          </div>

          <hr>

          <h4>Select Questions Per Subject</h4>

          <?php foreach ($subjects as $subject): ?>
            <div class="card" style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0"><?= htmlspecialchars($subject['Subject']) ?></h5>
                <label class="mb-0">
                  <input type="checkbox" class="select-all" data-target="question-list-<?= $subject['SubjectID'] ?>">
                  Select All
                </label>
              </div>

              <input type="hidden" name="subject_ids[]" value="<?= $subject['SubjectID'] ?>">

              <div class="form-group mb-3">
                <label>Number of Questions:</label>
                <select name="num_questions[<?= htmlspecialchars($subject['Subject']) ?>]" 
                        class="form-control num-questions" 
                        style="width: 200px;" 
                        id="num-questions-<?= $subject['SubjectID'] ?>">
                  <?php for ($i = 1; $i <= 100; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                  <?php endfor; ?>
                </select>
              </div>

              <div class="question-list" 
                   id="question-list-<?= $subject['SubjectID'] ?>" 
                   style="max-height: 200px; overflow-y: auto; border-top: 1px solid #ccc; padding-top: 10px;">
                <!-- Questions load here via AJAX -->
                <em>Loading questions...</em>
              </div>
            </div>
          <?php endforeach; ?>

        </div>

        <div class="modal-footer">
          <a href="#" class="btn btn-default" data-dismiss="modal">Close</a>
          <button type="submit" name="btnAddTest" class="btn btn-info">Save Exam</button>
        </div>
      </div>
    </div>
  </div>
</form>

<!-- jQuery -->
<script src="../../../bower_components/jquery/dist/jquery.min.js"></script>

<script>
$(document).ready(function() {
  // Load questions initially
  let course = $('#test_desc').val();
  <?php foreach ($subjects as $subject): ?>
    $.post('loaddata.php', {
      course: course,
      subject: '<?= addslashes($subject['Subject']) ?>'
    }, function(data) {
      $('#question-list-<?= $subject['SubjectID'] ?>').html(data);
    });
  <?php endforeach; ?>

  // Reload on course change
  $('#test_desc').on('change', function() {
    let updatedCourse = $(this).val();
    <?php foreach ($subjects as $subject): ?>
      $.post('loaddata.php', {
        course: updatedCourse,
        subject: '<?= addslashes($subject['Subject']) ?>'
      }, function(data) {
        $('#question-list-<?= $subject['SubjectID'] ?>').html(data);
      });
    <?php endforeach; ?>
  });

  // Select all functionality
  $(document).on('change', '.select-all', function() {
    const targetId = $(this).data('target');
    const isChecked = $(this).is(':checked');
    const $list = $('#' + targetId);
    $list.find('input[type="checkbox"]').prop('checked', isChecked);

    updateQuestionCount($list); // update question count
  });

  // When any question checkbox changes
  $(document).on('change', '.question-list input[type="checkbox"]', function() {
    const list = $(this).closest('.question-list');
    const allBoxes = list.find('input[type="checkbox"]');
    const checkedBoxes = list.find('input[type="checkbox"]:checked');
    const selectAll = list.closest('.card').find('.select-all');
    selectAll.prop('checked', allBoxes.length === checkedBoxes.length);

    updateQuestionCount(list);
  });

  // Function to auto-update number of questions
  function updateQuestionCount(list) {
    const subjectId = list.attr('id').split('-')[2];
    const count = list.find('input[type="checkbox"]:checked').length;
    const selectDropdown = $('#num-questions-' + subjectId);
    const maxOptions = selectDropdown.find('option').length;

    if (count > 0 && count <= maxOptions) {
      selectDropdown.val(count);
    }
  }
});
</script>