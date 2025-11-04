<?php 
include("../../header.php"); 
$user_id = $_SESSION['user_id'];
?>

<style type="text/css">
  .row {
    margin-bottom: 5px;
  }
</style>

<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <h1>
      RESULTS
      <i><small>This is where the results of examination</small></i>
    </h1>

    <form action="" method="POST">
      <div class="container content">
        <div class="col-sm-2"></div>
        <div class="col-sm-8">
          <div class="panel">
            <div class="panel-body"> 

              <!-- Date -->
              <div class="row">
                <div class="col-sm-12 search1">
                  <label class="col-sm-3">Date Taken:</label>
                  <div class="col-sm-9">
                    <div class="input-group">
                      <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                      </div>
                      <input 
                        type="date" 
                        name="date_taken" 
                        class="form-control"
                        value="<?php echo isset($_POST['date_taken']) ? $_POST['date_taken'] : ''; ?>">
                    </div>
                  </div>
                </div>
              </div>  

              <!-- Course -->
              <div class="row">
                <div class="col-sm-12 search1">
                  <label class="col-sm-3">Course:</label>
                  <div class="col-sm-9"> 
                    <select id="Course" name="Course" style="width: 100%;" class="form-control select2">
                      <option value="">-- Select Course --</option>
                      <?php 
                        $stmt = $conn->prepare("SELECT DISTINCT test_desc FROM examproper ORDER BY test_desc ASC");
                        $stmt->execute();  
                        while($row = $stmt->fetch()){
                          $selected = (isset($_POST['Course']) && $_POST['Course'] == $row['test_desc']) ? 'selected' : '';
                          echo '<option '.$selected.'>'.htmlspecialchars($row['test_desc']).'</option>';
                        } 
                      ?> 
                    </select>
                  </div>
                </div>
              </div>    

              <!-- Semester -->
              <div class="row">
                <div class="col-sm-12 search1">
                  <label class="col-sm-3">Semester:</label>
                  <div class="col-sm-9">
                    <select name="Semester" style="width: 100%;" class="form-control select2">
                      <option value="">-- Select Semester --</option>
                      <option value="1ST SEMESTER" <?php echo (isset($_POST['Semester']) && $_POST['Semester']=="1ST SEMESTER") ? "selected" : ""; ?>>1ST SEMESTER</option>
                      <option value="2ND SEMESTER" <?php echo (isset($_POST['Semester']) && $_POST['Semester']=="2ND SEMESTER") ? "selected" : ""; ?>>2ND SEMESTER</option>
                    </select>  
                  </div>
                </div>
              </div>    

              <!-- Submit -->
              <div class="row">
                <div class="col-sm-12 search1">
                  <label class="col-sm-3"></label>
                  <div class="col-sm-9">
                    <input type="submit" name="submit" class="btn btn-success" value="Search">
                  </div>
                </div>
              </div>  

            </div>
          </div> 
        </div>
        <div class="col-sm-2"></div> 
      </div>
    </form>
  </section>

  <!-- Main content -->
  <section class="content">
    <?php
      if (isset($_POST['submit'])) {   // ✅ Only run after form submit
        $date_taken = !empty($_POST['date_taken']) ? $_POST['date_taken'] : "";
        $course     = !empty($_POST['Course']) ? $_POST['Course'] : "";
        $semester   = !empty($_POST['Semester']) ? $_POST['Semester'] : ""; 

        // build query safely
        $sql = "SELECT SRE.*, 
                       U.fname, U.mname, U.lname, 
                       E.test_desc, E.Semester, E.passing_rate, E.total_questions
                FROM studentresult_exams AS SRE
                JOIN examproper AS E ON SRE.access_code = E.access_code
                JOIN users AS U ON SRE.student_id = U.user_id
                WHERE 1=1";

        if (!empty($course)) {
          $sql .= " AND E.test_desc = :course";
        }
        if (!empty($semester)) {
          $sql .= " AND E.Semester = :semester"; 
        }
        if (!empty($date_taken)) {
          $sql .= " AND DATE(SRE.date_taken) = :date_taken";
        }

        $sql .= " ORDER BY SRE.percentage DESC";

        $stmt = $conn->prepare($sql);

        if (!empty($course)) $stmt->bindParam(':course', $course);
        if (!empty($semester)) $stmt->bindParam(':semester', $semester);
        if (!empty($date_taken)) $stmt->bindParam(':date_taken', $date_taken);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
    ?>
    <div class="box">
      <div class="box-body table-responsive no-padding">

        <!-- Title Section -->
        <div style="text-align:center; margin-bottom:20px; margin-top: 10px;">
          <h3 style="margin:0; font-weight:bold;">BSA</h3>
          <p style="margin:0;">College of Agriculture</p>
          <p style="margin:0; font-weight:bold; text-transform:uppercase;">Overall Result</p>
        </div>

        <!-- Teacher Info -->
        <p style="margin-bottom:20px; font-size:14px;">
          <!-- Summary of search filters -->
          <?php if($course || $semester || $date_taken): ?>
              <?php if($semester) echo "Semester: <i>".htmlspecialchars($semester)."</i><br>"; ?>
              <?php if($date_taken) echo "Date Taken: <i>".htmlspecialchars($date_taken)."</i><br>"; ?>
          <?php endif; ?>
          <strong>Teacher:</strong> 
          <i><?php echo $_SESSION['firstname']." ". $_SESSION['lastname']; ?></i>
        </p>

        <!-- Results Table -->
        <table class="table table-bordered table-hover" style="font-size:13px; text-align:center;">
          <thead style="background:#3c8dbc; color:white;">
            <tr>
              <th>Rank No.</th>
              <th>Name</th>
              <th>Program/Course</th>
              <th>Score</th>
              <th>Percentage</th>
              <th>Total Questions</th>
              <th>Required %</th>
              <th>Remarks</th>
              <th>Date Taken</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $rank = 1;
              while($row = $stmt->fetch()):
                $remarksClass = ($row['remarks'] == "PASSED") ? "color:green; font-weight:bold;" : "color:red; font-weight:bold;";
            ?>
              <tr>
                <td><?php echo $rank; ?></td>
                <td style="text-align:left;"><?php echo htmlspecialchars($row['fname']." ".$row['mname']." ".$row['lname']); ?></td>
                <td><?php echo htmlspecialchars($row['test_desc']); ?></td>
                <td><?php echo $row['score']; ?></td>
                <td><?php echo $row['percentage']."%"; ?></td>
                <td><?php echo $row['total_questions']; ?></td>
                <td><?php echo $row['passing_rate']."%"; ?></td>
                <td style="<?php echo $remarksClass; ?>"><?php echo $row['remarks']; ?></td>
                <td><?php echo date("M d, Y", strtotime($row['date_taken'])); ?></td>
              </tr>
            <?php 
                $rank++;
              endwhile;
            ?>
          </tbody>
        </table>

      </div>
    </div>


    <!-- Print and Export -->
    <div class="row no-print">
      <center>
        <button type="button" class="btn btn-info pull-center" onclick="window.print()">Print Result</button>
        <br><br>
        <a href="export.php?Course=<?php echo urlencode($course); ?>&Semester=<?php echo urlencode($semester);?>&date_taken=<?php echo urlencode($date_taken); ?>"> 
          <button type="button" class="btn btn-info pull-center">EXPORT TO EXCEL</button>
        </a> 
      </center>
    </div>
    <?php 
        } else {
          echo "<p style='text-align:center; margin-top:20px;'>No results found for your search.</p>";
        }
      } // ✅ end if form submitted
    ?>
  </section>
</div>

Prepared by:
<i><?php echo $_SESSION['firstname']." ". $_SESSION['lastname'] ?></i>

<div class="row no-print">      
  <?php include("../../footer.php"); ?>
</div>
