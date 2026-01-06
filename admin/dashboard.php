<?php
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/login.php");
    exit;
}

$name = $_SESSION['user']['fullname'];

// QUICK STATS
$totalApplicants = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM users WHERE role='applicant'
"))['total'];

$totalApplications = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM applications
"))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM applications WHERE status='pending'
"))['total'];

$incomplete = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM applications WHERE status='incomplete'
"))['total'];

$complete = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM applications WHERE status='complete'
"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


<!-- GLOBAL STYLE -->
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<style>
body{
  background:#f4f6f9;
  overflow-x:hidden;
}

/* SIDEBAR */
#sidebar{
  width:240px;
  height:100vh;
  position:fixed;
  background:#212529; /* dark admin theme */
  color:white;
  transition:0.3s;
  padding:20px;
}
#sidebar.hide{
  margin-left:-240px;
}
#sidebar a{
  color:white;
  text-decoration:none;
  display:flex;
  align-items:center;
  padding:10px;
  border-radius:6px;
}
#sidebar a:hover{
  background:rgba(255,255,255,0.15);
}
#sidebar i{
  margin-right:10px;
}

/* MAIN */
#main{
  margin-left:240px;
  transition:0.3s;
  padding:20px;
}
#main.full{
  margin-left:0;
}

/* TOP BAR */
.topbar{
  background:white;
  padding:10px 15px;
  border-radius:8px;
  display:flex;
  align-items:center;
  gap:10px;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
.hamburger{
  font-size:22px;
  cursor:pointer;
}
.stat-icon{
  font-size:32px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar">
  <h4>Admin Panel</h4>

  <p class="small">
    Welcome,<br>
    <b><?= htmlspecialchars($name) ?></b>
  </p>

  <a href="dashboard.php">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>

  <!-- OPTIONAL FUTURE LINKS -->
  <!--
  <a href="users.php"><i class="bi bi-people"></i> Manage Users</a>
  <a href="reports.php"><i class="bi bi-bar-chart"></i> Reports</a>
  -->

  <a href="../auth/logout.php">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>
</div>

<!-- MAIN CONTENT -->
<div id="main">

  <!-- TOP BAR -->
  <div class="topbar mb-4">
    <span class="hamburger" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </span>
    <h5 class="mb-0">Admin Dashboard</h5>
  </div>

  <!-- STATS CARDS -->
  <div class="row g-3">


  <div class="col-md-3">
    <div class="card shadow-sm h-100">
        <div class="card-body text-center">
            <i class="bi bi-calendar-event text-primary fs-1"></i>
            <h5 class="mt-3">Manage Holidays</h5>
            <p class="text-muted small">
                Set official holidays and non-working days
            </p>
            <a href="holidays.php" class="btn btn-outline-primary btn-sm">
                Open
            </a>
        </div>
    </div>
</div>


    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-people text-primary stat-icon"></i>
          <h5 class="mt-2"><?= $totalApplicants ?></h5>
          <p class="text-muted small mb-0">Applicants</p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-folder text-secondary stat-icon"></i>
          <h5 class="mt-2"><?= $totalApplications ?></h5>
          <p class="text-muted small mb-0">Total Applications</p>
        </div>
      </div>
    </div>

    <div class="col-md-2">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-hourglass-split text-warning stat-icon"></i>
          <h5 class="mt-2"><?= $pending ?></h5>
          <p class="text-muted small mb-0">Pending</p>
        </div>
      </div>
    </div>

    <div class="col-md-2">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-x-circle text-danger stat-icon"></i>
          <h5 class="mt-2"><?= $incomplete ?></h5>
          <p class="text-muted small mb-0">Incomplete</p>
        </div>
      </div>
    </div>

    <div class="col-md-2">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-check-circle text-success stat-icon"></i>
          <h5 class="mt-2"><?= $complete ?></h5>
          <p class="text-muted small mb-0">Complete</p>
        </div>
      </div>
    </div>

  </div>

  <!-- INFO -->
  <div class="alert alert-info mt-4">
    <i class="bi bi-info-circle"></i>
    This dashboard provides an overview of system usage and application statuses.
  </div>

</div>

<script>
function toggleSidebar(){
  document.getElementById("sidebar").classList.toggle("hide");
  document.getElementById("main").classList.toggle("full");
}
</script>

</body>
</html>
