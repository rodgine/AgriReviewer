<?php 
include("../../../connections/db-connect.php");
include("../../../connections/date-timezone.php");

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
  <title>BSA Reviewer - Examinee</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="../../../bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../../bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../../../bower_components/Ionicons/css/ionicons.min.css">
  <!-- AdminLTE base (for compatibility) -->
  <link rel="stylesheet" href="../../../dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../../../dist/css/skins/_all-skins.min.css">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600">

  <style>
    body {
      font-family: "Poppins", sans-serif !important;
      background-color: #ffffff !important;
      color: #000 !important;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background-color: #7B1113 !important; 
      border: none !important;
      box-shadow: 0 2px 5px rgba(0,0,0,0.15);
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      color: #fff !important;
      font-weight: 600;
      font-size: 18px;
    }

    .navbar-brand img {
      height: 35px;
      margin-right: 8px;
    }

    .navbar-nav > li > a {
      color: #fff !important;
      font-weight: 500;
      padding: 10px 15px;
      transition: background-color 0.2s;
    }

    .navbar-nav > li > a:hover,
    .navbar-nav > .active > a {
      background-color: #5e0d0e !important;
      border-radius: 6px;
    }

    .navbar-right img {
      border-radius: 50%;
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

    /* Remove sidebar spacing if AdminLTE tries to apply it */
    .content-wrapper, .content-container {
      margin-left: 0 !important;
    }
  </style>
</head>

<body>
  <!-- ✅ NAVBAR -->
  <nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="container-fluid">
      <!-- LEFT: Logo -->
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mainNavbar">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>

        <a class="navbar-brand" href="../../home/index/">
          <img src="../../../img/logoagri.png" alt="Logo">
          CSU Reviewer
        </a>
      </div>

      <!-- CENTER + RIGHT -->
      <div class="collapse navbar-collapse" id="mainNavbar" style="text-align:center;">
        <!-- CENTER LINKS -->
        <ul class="nav navbar-nav" style="float:none; display:inline-block;">
          <li class="<?php echo (currentpage_admin()=='index') ? 'active' : ''; ?>"><a href="../../home/index/">Home</a></li>
          <li class="<?php echo (currentpage_admin()=='pretest') ? 'active' : ''; ?>"><a href="../../assessments/pretest/">Pre-Test</a></li>
          <li class="<?php echo (currentpage_admin()=='examproper') ? 'active' : ''; ?>"><a href="../../assessments/examproper/">Preboard Exam</a></li>
          <li class="<?php echo (currentpage_admin()=='results') ? 'active' : ''; ?>"><a href="../../assessments/results/">Results</a></li>

          <?php if($_SESSION['usertype_id']==1) { ?>
            <li class="<?php echo (currentpage_admin()=='users') ? 'active' : ''; ?>"><a href="../../manage/users/">Accounts</a></li>
          <?php } ?>
        </ul>

        <!-- RIGHT USER DROPDOWN -->
        <ul class="nav navbar-nav navbar-right">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="../../../img/logoagri.png" alt="User" width="25" height="25" style="margin-right:6px;">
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

  <!-- ✅ MAIN CONTENT -->
  <div class="content-container">
