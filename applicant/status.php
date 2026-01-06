<?php
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
    header("Location: ../auth/login.php");
    exit;
}

$uid = $_SESSION['user']['id'];

/* GET LATEST APPLICATION */
$res = mysqli_query($conn, "
    SELECT a.*, p.type_name
    FROM applications a
    JOIN permit_types p ON a.permit_type_id = p.id
    WHERE a.applicant_id = $uid
    ORDER BY a.created_at DESC
    LIMIT 1
");

$app = mysqli_fetch_assoc($res);

/* =======================
   ✅ ADD ONLY: CHECK APPOINTMENT
======================= */
$hasAppointment = false;
if ($app) {
    $check = mysqli_query($conn, "
        SELECT id FROM appointments 
        WHERE application_id = {$app['id']}
        LIMIT 1
    ");
    if (mysqli_num_rows($check) > 0) {
        $hasAppointment = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Application Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
body{
    background:#f4f6f9;
}
.card{
    border-radius:18px;
}
.status-badge{
    font-size:14px;
    padding:8px 14px;
    border-radius:20px;
}
.section-title{
    font-weight:600;
}
.info-box{
    background:#f8f9fa;
    border-left:4px solid #0d6efd;
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-lg">
<div class="card-body p-4 text-center">

<h4 class="mb-3">
<i class="bi bi-bar-chart-line"></i>
Application Status
</h4>

<?php if(!$app){ ?>

<div class="alert alert-warning">
<i class="bi bi-exclamation-circle"></i>
You have not submitted any application yet.
</div>

<a href="apply.php" class="btn btn-primary">
Apply for Permit
</a>

<?php } else { ?>

<p class="section-title mb-1">Permit Type</p>
<h5 class="text-primary">
<?= htmlspecialchars($app['type_name']) ?>
</h5>

<hr>

<p class="section-title mb-2">Current Status</p>

<?php
$status = $app['status'];
$badgeClass = match($status){
    'pending' => 'bg-warning text-dark',
    'incomplete' => 'bg-danger',
    'complete' => 'bg-success',
    'approved' => 'bg-primary',
    default => 'bg-secondary'
};
?>

<span class="badge status-badge <?= $badgeClass ?>">
<?= ucfirst($status) ?>
</span>

<?php if(!empty($app['remarks'])){ ?>
<div class="info-box p-3 mt-4 text-start">
<p class="section-title mb-1">
<i class="bi bi-chat-left-text"></i>
Officer Remarks
</p>
<p class="mb-0"><?= nl2br(htmlspecialchars($app['remarks'])) ?></p>
</div>
<?php } ?>

<div class="info-box p-3 mt-4 text-start">
<p class="section-title mb-1">
<i class="bi bi-info-circle"></i>
Next Step
</p>

<?php if($status === 'pending'){ ?>

<p class="mb-0">
Your application is currently under pre-screening.
Please wait for the officer’s review.
</p>

<?php } elseif($status === 'incomplete'){ ?>

<p class="mb-0">
Please review the remarks and re-upload the required documents.
</p>

<?php } elseif($status === 'complete'){ ?>

<?php if(!$hasAppointment){ ?>
<p class="mb-1">
Your documents are complete. You may now proceed to appointment booking.
</p>
<a href="appointment.php" class="btn btn-success btn-sm mt-2">
<i class="bi bi-calendar-plus"></i> Book Appointment
</a>
<?php } else { ?>
<p class="mb-0 text-success">
<i class="bi bi-check-circle"></i>
Appointment already booked. Please wait for your scheduled date.
</p>
<?php } ?>

<?php } elseif($status === 'approved'){ ?>

<p class="mb-0">
Your application has been approved. Please follow further instructions.
</p>

<?php } ?>
</div>

<a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-4">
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
