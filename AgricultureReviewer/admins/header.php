<?php 
include("../../../connections/db-connect.php");
include("../../../connections/date-timezone.php");
include("../../sql_functions.php"); 

if(!isset($_SESSION['user_id'])){
  header("location:../../../");
  exit();
}

function currentpage_admin(){
  $this_page = $_SERVER['SCRIPT_NAME'];
  $bits = explode('/', $this_page);
  return $bits[4];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>BSA Reviewer - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../../bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../../../bower_components/Ionicons/css/ionicons.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="../../../bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="../../../bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="../../../plugins/iCheck/all.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="../../../bower_components/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
  <!-- Bootstrap time Picker -->
  <link rel="stylesheet" href="../../../plugins/timepicker/bootstrap-timepicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="../../../bower_components/select2/dist/css/select2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../../dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins -->
  <link rel="stylesheet" href="../../../dist/css/skins/_all-skins.min.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../../../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../../bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <style>
    body {
      font-family: "Poppins", sans-serif !important;
      background-color: #ffffff !important;
      color: #000 !important;
      letter-spacing: 0.4px !important;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #7B1113 !important; /* CSU dark red */
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }

    .navbar-brand img {
      height: 40px;
      width: 40px;
    }

    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
      padding: 8px 15px;
      transition: background-color 0.2s ease;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #5e0d0e !important;
      border-radius: 6px;
    }

    .dropdown-menu {
      border: none;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .content-container {
      margin-top: 100px;
      padding: 30px 20px;
      max-width: 100%;
      margin-left: auto;
      margin-right: auto;
    }

    .content-wrapper, .content-container {
      margin-left: 0 !important;
    }

    .welcome-card {
      background-color: #00bfff;
      color: #fff;
      padding: 20px 25px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      font-size: 16px;
      margin-top: 15px;
    }
  </style>
</head>

<body>
  <!-- ✅ NAVBAR -->
  <nav class="navbar navbar-inverse navbar-fixed-top" style="background-color:#7B1113; border:none; box-shadow:0 2px 5px rgba(0,0,0,0.2);">
    <div class="container-fluid">

      <!-- LEFT: Logo + Text -->
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNavbar">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>

        <a class="navbar-brand" href="../../home/index/" style="color:#fff; display:flex; align-items:center;">
          <img src="../../../img/logoagri.png" alt="Logo" style="height:35px; margin-right:8px;">
          <span style="font-weight:600;">CSU Reviewer</span>
        </a>
      </div>

      <!-- CENTER + RIGHT CONTENT -->
      <div class="collapse navbar-collapse" id="mainNavbar" style="text-align:center;">
        <!-- CENTER: Nav links -->
        <ul class="nav navbar-nav" style="float:none; display:inline-block;">
          <li class="<?php echo (currentpage_admin()=='index') ? 'active' : ''; ?>"><a href="../../home/index/">Home</a></li>
          <li class="<?php echo (currentpage_admin()=='databank') ? 'active' : ''; ?>"><a href="../../assessments/databank/">Question Bank</a></li>
          <li class="<?php echo (currentpage_admin()=='pretest') ? 'active' : ''; ?>"><a href="../../assessments/pretest/">Pre-Test</a></li>
          <li class="<?php echo (currentpage_admin()=='examproper') ? 'active' : ''; ?>"><a href="../../assessments/examproper/">Preboard Exam</a></li>
          <li><a href="../../assessments/results/">Results</a></li>

          <?php if($_SESSION['usertype_id']==1) { ?>
            <li class="<?php echo (currentpage_admin()=='subject') ? 'active' : ''; ?>"><a href="../../assessments/subject/">Subject</a></li>
            <li class="<?php echo (currentpage_admin()=='users') ? 'active' : ''; ?>"><a href="../../manage/users/">Accounts</a></li>
          <?php } ?>
        </ul>

        <!-- RIGHT: User dropdown -->
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff;">
              <img src="../../../img/logoagri.png" alt="User" class="img-circle" width="25" height="25" style="margin-right:6px;">
              <?php echo $_SESSION['firstname']; ?> <span class="caret"></span>
            </a>
            <ul class="dropdown-menu" style="border-radius:8px;">
              <li class="text-center" style="padding:10px;">
                <img src="../../../img/csulogo.png" class="img-circle" width="70" height="70" alt="User Image">
                <p style="margin-top:5px; font-weight:600;"><?php echo $_SESSION['firstname']." ".$_SESSION['lastname']; ?></p>
              </li>
              <li role="separator" class="divider"></li>
              <li><a href="../../logout.php/" class="text-center">Sign out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="content-container">
