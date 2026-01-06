<?php
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/login.php");
    exit;
}

$msg = "";

if($_SERVER['REQUEST_METHOD']==='POST'){
    $date = $_POST['date'];
    $desc = mysqli_real_escape_string($conn,$_POST['desc']);

    mysqli_query($conn,"
        INSERT INTO holidays (holiday_date, description)
        VALUES ('$date','$desc')
    ");

    $msg = "Holiday added successfully.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Holidays</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{ background:#f4f6f9; }
.card{ border-radius:18px; }
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="mb-4">
<i class="bi bi-calendar-event"></i> Manage Holidays
</h4>

<?php if($msg){ ?>
<div class="alert alert-success">
<i class="bi bi-check-circle"></i> <?= $msg ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label fw-semibold">Holiday Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Description</label>
<input type="text" name="desc" class="form-control" placeholder="e.g. New Year, Independence Day" required>
</div>

<button class="btn btn-primary w-100">
<i class="bi bi-plus-circle"></i> Add Holiday
</button>

<a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
