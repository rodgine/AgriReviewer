<?php
include('connections/db-connect.php');
// ========================== LOGIN ==========================
if (isset($_POST['btn-login'])) {
  $username = $_REQUEST['username'];
  $password = $_REQUEST['password'];

  $user_retrieve = $conn->prepare("SELECT * FROM users WHERE username = '$username' AND password = '$password'");
  $user_retrieve->execute();

  if ($user_retrieve->rowCount() > 0) {
    while ($row = $user_retrieve->fetch()) {
      $_SESSION['usertype_id'] = $row['usertype_id'];
      $_SESSION['user_id'] = $row['user_id'];
      $_SESSION['firstname'] = $row['fname'];
      $_SESSION['middlename'] = $row['mname'];
      $_SESSION['lastname'] = $row['lname'];
      $_SESSION['course'] = $row['course'];

      $usertype_id = $_SESSION['usertype_id'];

      if ($usertype_id == 3) {
        echo "<script type='text/javascript'>window.location.href = 'students/home/index/';</script>";
      } elseif ($usertype_id == 1 || $usertype_id == 2) {
        echo "<script type='text/javascript'>window.location.href = 'admins/home/index/';</script>";
      }
    }
  } else {
    echo "<script>alert('Invalid username or password. Please try again.');</script>";
  }
}

// ========================== REGISTER ==========================
if (isset($_POST['btn-register'])) {
  $fname = $_REQUEST['fname'];
  $mname = $_REQUEST['mname'];
  $lname = $_REQUEST['lname'];
  $course = $_REQUEST['course'];
  $year = $_REQUEST['year'];
  $username = $_REQUEST['username'];
  $password = $_REQUEST['password'];

  // Default usertype_id = 3 for student
  $insert = $conn->prepare("INSERT INTO users (fname, mname, lname, course, year, username, password, usertype_id)
                            VALUES ('$fname', '$mname', '$lname', '$course', '$year', '$username', '$password', 3)");
  if ($insert->execute()) {
    echo "<script>alert('Registration successful! You can now login.');</script>";
    echo "<script>window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Registration failed. Please try again.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>BSA Reviewer</title>

  <!-- Bootstrap 4 -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: "Poppins", sans-serif !important;
      background-color: #fff;
      color: #333;
    }
    header.masthead {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                  url('img/header.jpg') center/cover no-repeat;
      height: 100vh;
      display: flex;
      align-items: center;
      text-align: center;
      color: white;
    }
    .masthead h1 {
      font-weight: 700;
      font-size: 2.5rem;
    }
    .masthead p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    .btn-login-main {
      background-color: #007bff;
      border: none;
      padding: 12px 30px;
      font-weight: 500;
      border-radius: 50px;
      transition: 0.3s;
    }
    .btn-login-main:hover {
      background-color: #0056b3;
    }
    .modal-content {
      border-radius: 15px;
      padding: 20px;
    }
    .modal-header {
      border-bottom: none;
    }
    .form-control {
      border-radius: 8px;
    }
    .modal-footer {
      border-top: none;
    }
    .link-register {
      cursor: pointer;
      color: #007bff;
    }
    .link-register:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header class="masthead">
    <div class="container">
      <h1><strong>Welcome to Online Examination Review System</strong></h1>
      <hr class="bg-light" style="width: 60px; height: 3px;">
      <p>Agriculture Reviewer System</p>
      <button class="btn btn-primary btn-login-main" data-toggle="modal" data-target="#loginModal">
        <i class="fas fa-sign-in-alt mr-2"></i> Login
      </button>
    </div>
  </header>

  <!-- LOGIN MODAL -->
  <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-circle mr-2"></i>Login</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="">
          <div class="modal-body">
            <div class="form-group">
              <label><i class="fas fa-user mr-2"></i>Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            <div class="form-group">
              <label><i class="fas fa-lock mr-2"></i>Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <p class="text-center mb-0">
              Don't have an account?
              <span class="link-register" data-toggle="modal" data-target="#registerModal" data-dismiss="modal">Register here</span>
            </p>
          </div>
          <div class="modal-footer justify-content-center">
            <button type="submit" name="btn-login" class="btn btn-primary w-50">
              <i class="fas fa-sign-in-alt mr-1"></i> Login
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- REGISTER MODAL -->
  <div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fas fa-user-plus mr-2"></i>Register</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="">
          <div class="modal-body">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label><i class="fas fa-id-card mr-2"></i>First Name</label>
                <input type="text" name="fname" class="form-control" placeholder="First name" required>
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-id-card mr-2"></i>Middle Name</label>
                <input type="text" name="mname" class="form-control" placeholder="Middle name">
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-id-card mr-2"></i>Last Name</label>
                <input type="text" name="lname" class="form-control" placeholder="Last name" required>
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-graduation-cap mr-2"></i>Course</label>
                <input type="text" name="course" class="form-control" placeholder="Course" required>
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-calendar-alt mr-2"></i>Year</label>
                <input type="text" name="year" class="form-control" placeholder="Year Level" required>
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-user mr-2"></i>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
              </div>
              <div class="form-group col-md-6">
                <label><i class="fas fa-lock mr-2"></i>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
              </div>
            </div>
            <p class="text-center mt-2 mb-0">
              Already have an account?
              <span class="link-register" data-toggle="modal" data-target="#loginModal" data-dismiss="modal">Login here</span>
            </p>
          </div>
          <div class="modal-footer justify-content-center">
            <button type="submit" name="btn-register" class="btn btn-success w-50">
              <i class="fas fa-user-check mr-1"></i> Register
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
