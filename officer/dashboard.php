<?php
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='officer'){
    header("Location: ../auth/login.php");
    exit;
}

$name = $_SESSION['user']['fullname'];

// FETCH APPLICATIONS
$applications = mysqli_query($conn,"
    SELECT a.id, a.status, a.created_at, u.fullname
    FROM applications a
    JOIN users u ON a.applicant_id = u.id
    ORDER BY a.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Officer Dashboard</title>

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
  background:#198754; /* green for officer */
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
</style>
</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar">
  <h4>Officer Panel</h4>

  <p class="small">
    Welcome,<br>
    <b><?= htmlspecialchars($name) ?></b>
  </p>

  <a href="dashboard.php">
    <i class="bi bi-speedometer2"></i> Dashboard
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
    <h5 class="mb-0">Applications for Screening</h5>
  </div>

  <!-- APPLICATION TABLE -->
  <div class="card shadow-sm">
    <div class="card-body p-0">

      <table class="table table-striped table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Applicant Name</th>
            <th>Status</th>
            <th>Date Submitted</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
        <?php if(mysqli_num_rows($applications)==0){ ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">
              No applications found.
            </td>
          </tr>
        <?php } ?>

        <?php while($a=mysqli_fetch_assoc($applications)){ ?>
          <tr>
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['fullname']) ?></td>
            <td>
              <?php
                $badge="secondary";
                if($a['status']=="pending") $badge="warning";
                if($a['status']=="complete") $badge="primary";
                if($a['status']=="approved") $badge="success";
                if($a['status']=="incomplete") $badge="danger";
              ?>
              <span class="badge bg-<?= $badge ?>">
                <?= ucfirst($a['status']) ?>
              </span>
            </td>
            <td><?= date("M d, Y", strtotime($a['created_at'])) ?></td>
            <td>
              <a href="screening.php?id=<?= $a['id'] ?>"
                 class="btn btn-sm btn-outline-success">
                <i class="bi bi-search"></i> Review
              </a>
            </td>
          </tr>
        <?php } ?>
        </tbody>

      </table>

    </div>
  </div>

  <!-- INFO -->
  <div class="alert alert-info mt-3">
    <i class="bi bi-info-circle"></i>
    Click <b>Review</b> to validate documents and mark applications as Complete or Incomplete.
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
