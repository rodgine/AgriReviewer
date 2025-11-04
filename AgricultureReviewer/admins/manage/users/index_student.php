<?php 
include("../../header.php"); 
include("modals.php"); 

$user_id = $_SESSION['user_id'];

// fetch only students
$stmt = $conn->prepare("SELECT * FROM users WHERE usertype_id = 3");
$stmt->execute(); 
?>

<!-- =============================================== -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Modify Student Accounts <br>
      <button type="button" class="btn btn-default"><a href="index.php">All Users Account</a></button>
      <button type="button" class="btn btn-default"><a href="index_student.php">Student's Account</a></button>
      <button type="button" class="btn btn-default"><a href="index_admin.php">Admin Account</a></button>
    </h1>
  </section>

  <section class="content">
    <!-- Main content -->
    <div class="box">
      <div class="box-header">
        <!-- Add single user -->
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-adduser3">Add User</button>

        <!-- Bulk add users -->
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-bulkadd">Bulk Add (CSV)</button>
      </div>

      <div class="box-body table-responsive no-padding">
        <table class="table table-hover">
          <tr>
            <th>No.</th>
            <th>Student ID No.</th>
            <th>Name</th>
            <th>Course</th>
            <th>Username</th>
            <th>Manage</th>
          </tr>

          <?php 
          $numbering = 1;
          while($row = $stmt->fetch()){
          ?>
          <tr>
            <td><?php echo $numbering;?> </td>
            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['fname']." ".$row['mname']." ".$row['lname']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td>
              <a href="user-update.php?user_id=<?php echo $row['user_id']; ?>"><i class="fa fa-edit"> Edit</i></a> 
              <a href="user-delete.php?id=<?php echo $row['user_id']; ?>"><i class="fa fa-times"> Remove</i></a>
            </td>
          </tr>
          <?php 
            $numbering++;
          } 
          ?>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </section>
</div>
<!-- /.content-wrapper -->

<?php include("../../footer.php"); ?>


<!-- ================== Add Single Student Modal ================== -->
<div class="modal fade" id="modal-adduser3">
  <div class="modal-dialog">
    <div class="modal-content modal-lg">
      <form action="btn_functions.php" method="POST">
        <div class="modal-body">

          <div class="col-md-12">
            <div class="form-group">
              <label>Choose Usertype</label>
              <select class="form-control select2" name="usertype_id" style="width: 100%;">
                <option value="3">Student</option>
              </select>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>Firstname</label>
              <input type="text" name="firstname" class="form-control" placeholder="Enter firstname" required>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>Middlename</label>
              <input type="text" name="middlename" class="form-control" placeholder="Enter middlename">
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <label>Lastname</label>
              <input type="text" name="lastname" class="form-control" placeholder="Enter lastname" required>
            </div>
          </div>

          <div class="col-md-12">
            <label>PROGRAM/COURSE (*for student only)</label>
            <select name="course" class="form-control select2" style="width:100%">
              <?php 
              $stmt = $conn->prepare("SELECT * FROM tblcourse");
              $stmt->execute();  
              while($row = $stmt->fetch()){ 
                echo '<option>'.$row['Course'].'</option>'; 
              }
              ?> 
            </select>
          </div>

          <div class="col-md-12">
            <label>SEMESTER</label>
            <select name="year" class="form-control select2" style="width:100%">
              <option value="1ST SEMESTER">1ST SEMESTER</option>
              <option value="2ND SEMESTER">2ND SEMESTER</option>
            </select>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label>Password</label>
              <input type="text" name="password" class="form-control" placeholder="Enter password" required>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <input type="submit" name="btnAddUser" value="Save user" class="btn btn-success pull-right">
        </div>
      </form>
    </div>
  </div>
</div>


<!-- ================== Bulk Add Students Modal (CSV) ================== -->
<div class="modal fade" id="modal-bulkadd">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="import_students.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <h4 class="mb-3">Bulk Add Students</h4>

          <p class="text-muted">
            Upload a <strong>CSV</strong> or <strong>Excel (.xlsx)</strong> file.  
            Each row will create one student account.  
            Follow the exact format shown below:
          </p>

          <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm">
              <thead class="bg-light">
                <tr>
                  <th>student_id</th>
                  <th>firstname</th>
                  <th>middlename</th>
                  <th>lastname</th>
                  <th>course</th>
                  <th>semester</th>
                  <th>username</th>
                  <th>password</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>2025001</td>
                  <td>Juan</td>
                  <td>Damaso</td>
                  <td>Dela Cruz</td>
                  <td>BSIT</td>
                  <td>1ST SEMESTER</td>
                  <td>juandelacruz</td>
                  <td>pass123</td>
                </tr>
                <tr>
                  <td>2025002</td>
                  <td>Maria</td>
                  <td>Somera</td>
                  <td>Santos</td>
                  <td>BSA</td>
                  <td>2ND SEMESTER</td>
                  <td>mariasantos</td>
                  <td>secret456</td>
                </tr>
                <tr>
                  <td>2025003</td>
                  <td>Jose</td>
                  <td>Pascua</td>
                  <td>Reyes</td>
                  <td>BSBA</td>
                  <td>1ST SEMESTER</td>
                  <td>josereyes</td>
                  <td>welcome789</td>
                </tr>
              </tbody>
            </table>
          </div>

          <p>
            Need a ready-to-use file?  
            <a href="student_template.php" class="btn btn-link">Download Sample Template</a>
          </p>

          <div class="form-group">
            <label><strong>Select CSV or Excel file</strong></label>
            <input type="file" name="student_file" class="form-control" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" name="importStudents" class="btn btn-primary pull-right">Upload & Import</button>
        </div>
      </form>
    </div>
  </div>
</div>



