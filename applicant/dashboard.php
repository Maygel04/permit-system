<?php
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='applicant'){
    header("Location: ../auth/login.php");
    exit;
}

$name = $_SESSION['user']['fullname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Applicant Dashboard</title>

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
  background:#0d6efd;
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
  background:rgba(255,255,255,0.2);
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

.card-icon{
  font-size:40px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar">
  <h4>Permit System</h4>
  <p class="small">
    Welcome,<br>
    <b><?= htmlspecialchars($name) ?></b>
  </p>

  <a href="dashboard.php">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>
  <a href="apply.php">
    <i class="bi bi-file-earmark-plus"></i> Apply for Permit
  </a>
  <a href="appointment.php">
    <i class="bi bi-calendar-check"></i> Appointment
  </a>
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

    <?php if(isset($_SESSION['success'])){ ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle"></i>
    <?= $_SESSION['success']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['success']); } ?>




    <h5 class="mb-0">Applicant Dashboard</h5>
  </div>

  <!-- DASHBOARD CARDS -->
  <div class="row g-3">

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-file-earmark-text text-primary card-icon"></i>
          <h5 class="mt-2">Apply for Permit</h5>
          <p class="text-muted small">
            Submit your building permit application online.
          </p>
          <a href="apply.php" class="btn btn-primary btn-sm">
            Apply Now
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-check2-circle text-success card-icon"></i>
          <h5 class="mt-2">Application Status</h5>
          <p class="text-muted small">
            Track the status of your submitted application.
          </p>
          <a href="status.php" class="btn btn-success btn-sm">
            View Status
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-calendar-event text-warning card-icon"></i>
          <h5 class="mt-2">Appointment</h5>
          <p class="text-muted small">
            Book an appointment after pre-screening.
          </p>
          <a href="appointment.php" class="btn btn-warning btn-sm">
            Book Appointment
          </a>
        </div>
      </div>
    </div>

  </div>

  <!-- INFO BOX -->
  <div class="alert alert-info mt-4">
    <i class="bi bi-info-circle"></i>
    Please ensure that all required documents are complete before booking an appointment.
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
