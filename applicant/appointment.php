<?php
include("../config/db.php");

/* =======================
   AUTH CHECK
======================= */
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = $_SESSION['user']['id'];

/* =======================
   GET LATEST APPLICATION
======================= */
$appRes = mysqli_query($conn, "
    SELECT *
    FROM applications
    WHERE applicant_id = $uid
    ORDER BY created_at DESC
    LIMIT 1
");

$app = mysqli_fetch_assoc($appRes);

/* =======================
   GET APPOINTMENT
======================= */
$appointment = null;
if ($app) {
    $aptRes = mysqli_query($conn, "
        SELECT *
        FROM appointments
        WHERE application_id = {$app['id']}
        LIMIT 1
    ");
    $appointment = mysqli_fetch_assoc($aptRes);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointment Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Inter', sans-serif;
}
.card{ border-radius:18px; }
.label{ font-size:13px; color:#6c757d; }
.value{ font-size:16px; font-weight:600; }
.status-badge{
    padding:8px 14px;
    border-radius:20px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="text-center mb-4">
<i class="bi bi-calendar-check"></i> Appointment Status
</h4>

<?php if(!$app){ ?>

<!-- NO APPLICATION -->
<div class="alert alert-warning text-center">
<i class="bi bi-exclamation-circle"></i>
No application found.
</div>

<a href="dashboard.php" class="btn btn-outline-secondary w-100">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

<?php } elseif(!$appointment && $app['status'] === 'complete'){ ?>

<!-- COMPLETE BUT NOT YET BOOKED -->
<div class="alert alert-success text-center">
<i class="bi bi-check-circle"></i>
Your application is complete. You may now book your appointment.
</div>

<a href="book.php" class="btn btn-success w-100 mb-2">
<i class="bi bi-calendar-plus"></i> Book Appointment
</a>

<a href="dashboard.php" class="btn btn-outline-secondary w-100">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

<?php } elseif(!$appointment){ ?>

<!-- NOT COMPLETE & NO APPOINTMENT -->
<div class="alert alert-info text-center">
<i class="bi bi-info-circle"></i>
You have no scheduled appointment yet.
</div>

<a href="dashboard.php" class="btn btn-outline-secondary w-100">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

<?php } else { ?>

<!-- APPOINTMENT SCHEDULED -->
<div class="text-center mb-4">
<span class="badge bg-success status-badge">
<i class="bi bi-check-circle"></i> SCHEDULED
</span>
</div>

<div class="row mb-3">
<div class="col-6">
<p class="label mb-1">📆 Appointment Date</p>
<p class="value">
<?= date("F d, Y", strtotime($appointment['appointment_date'])) ?>
</p>
</div>

<div class="col-6">
<p class="label mb-1">⏰ Appointment Time</p>
<p class="value">
<?= htmlspecialchars($appointment['appointment_time']) ?>
</p>
</div>
</div>

<div class="alert alert-info">
<i class="bi bi-info-circle"></i>
Please arrive at least <b>15 minutes early</b> and bring your required documents.
</div>

<a href="dashboard.php" class="btn btn-outline-secondary w-100">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

<?php } ?>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
