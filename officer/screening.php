<?php
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    header("Location: ../auth/login.php");
    exit;
}

$app_id = (int)($_GET['id'] ?? 0);

/* APPLICATION INFO */
$appRes = mysqli_query($conn,"
    SELECT a.*, u.fullname, p.type_name
    FROM applications a
    JOIN users u ON a.applicant_id = u.id
    JOIN permit_types p ON a.permit_type_id = p.id
    WHERE a.id = $app_id
");
$app = mysqli_fetch_assoc($appRes);
if(!$app){ header("Location: dashboard.php"); exit; }

/* REQUIREMENTS + UPLOADS */
$reqs = mysqli_query($conn,"
    SELECT r.id req_id, r.requirement_name, r.allowed_file,
           u.file_name, u.viewed
    FROM requirements r
    LEFT JOIN uploads u
        ON r.id = u.requirement_id
        AND u.application_id = $app_id
    WHERE r.permit_type_id = {$app['permit_type_id']}
");

/* CHECK IF ALL FILES ARE VIEWED */
$allViewed = true;
$rows = [];
while($r = mysqli_fetch_assoc($reqs)){
    $rows[] = $r;
    if(!$r['file_name'] || !$r['viewed']){
        $allViewed = false;
    }
}

/* HANDLE STATUS CHANGE */
if(isset($_POST['complete']) && $allViewed){
    mysqli_query($conn,"
        UPDATE applications
        SET status='complete', remarks=NULL
        WHERE id=$app_id
    ");
    $_SESSION['success'] = "Application successfully reviewed and marked COMPLETE.";
    header("Location: dashboard.php"); exit;
}

if(isset($_POST['incomplete']) && $allViewed){
    $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
    mysqli_query($conn,"
        UPDATE applications
        SET status='incomplete', remarks='$remarks'
        WHERE id=$app_id
    ");
    $_SESSION['success'] = "Application reviewed and marked INCOMPLETE.";
    header("Location: dashboard.php"); exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Application Screening</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f4f6f9;}
.card{border-radius:18px;}
.badge-status{border-radius:20px;padding:6px 14px;}
.locked-box{
    background:#f1f3f5;
    border-radius:12px;
    padding:14px;
    font-size:14px;
}
</style>
</head>

<body>
<div class="container mt-5 col-md-10">
<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="mb-3">
<i class="bi bi-clipboard-check"></i> Application Screening
</h4>

<p class="mb-3">
<b>Applicant:</b> <?= htmlspecialchars($app['fullname']) ?> |
<b>Permit:</b> <?= htmlspecialchars($app['type_name']) ?> |
<b>Status:</b>

<?php
$badge = match($app['status']){
    'complete' => 'bg-success',
    'incomplete' => 'bg-danger',
    default => 'bg-warning'
};
?>
<span class="badge <?= $badge ?> badge-status">
<?= strtoupper($app['status']) ?>
</span>
</p>

<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
<th>Requirement</th>
<th>Uploaded File</th>
<th>Status</th>
</tr>
</thead>
<tbody>

<?php foreach($rows as $r){ ?>
<tr>
<td>
<?= htmlspecialchars($r['requirement_name']) ?><br>
<small class="text-muted">(<?= $r['allowed_file'] ?>)</small>
</td>

<td>
<?php if($r['file_name']){ ?>
<a href="#"
   class="view-file text-primary"
   data-req="<?= $r['req_id'] ?>"
   data-app="<?= $app_id ?>"
   data-file="<?= htmlspecialchars($r['file_name']) ?>">
<i class="bi bi-eye"></i> View File
</a>
<?php } else { ?>
<span class="text-muted">No file uploaded</span>
<?php } ?>
</td>

<td>
<?php if($r['file_name'] && $r['viewed']){ ?>
<span class="badge bg-success">
<i class="bi bi-check-circle"></i> Viewed
</span>
<?php } else { ?>
<span class="badge bg-danger">
<i class="bi bi-x-circle"></i> Not Viewed
</span>
<?php } ?>
</td>
</tr>
<?php } ?>

</tbody>
</table>

<!-- ===== COMPLETE STATE ===== -->
<?php if($app['status']==='complete'){ ?>

<div class="alert alert-success d-flex gap-2 align-items-start mt-4">
<i class="bi bi-check-circle-fill fs-4"></i>
<div>
<h6 class="mb-1 fw-semibold">Application Successfully Reviewed</h6>
<p class="mb-0 small">
All uploaded documents have been reviewed and verified.
This application is now finalized and locked.
</p>
</div>
</div>

<div class="locked-box mt-3">
<i class="bi bi-lock-fill"></i>
Screening actions are disabled to maintain record integrity.
</div>

<a href="dashboard.php" class="btn btn-outline-secondary mt-4">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

<?php } else { ?>

<!-- ===== ACTION FORM ===== -->
<form method="POST">

<textarea name="remarks"
 class="form-control mb-3"
 placeholder="Remarks (required if incomplete)"
 required></textarea>

<div class="d-flex gap-2">

<button name="complete"
 class="btn btn-success"
 <?= !$allViewed?'disabled':'' ?>>
<i class="bi bi-check-circle"></i> Mark Complete
</button>

<button name="incomplete"
 class="btn btn-danger"
 <?= !$allViewed?'disabled':'' ?>>
<i class="bi bi-chat-left-text"></i> Mark Incomplete
</button>

<a href="dashboard.php" class="btn btn-outline-secondary">
<i class="bi bi-arrow-left"></i> Back
</a>

</div>

<?php if(!$allViewed){ ?>
<div class="alert alert-warning mt-3">
<i class="bi bi-exclamation-circle"></i>
Please view all uploaded files before making a decision.
</div>
<?php } ?>

</form>
<?php } ?>

</div>
</div>
</div>

<!-- ================= VIEW FILE MODAL ================= -->
<div class="modal fade" id="fileModal" tabindex="-1">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">
<i class="bi bi-file-earmark-text"></i> Uploaded Document
</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body" style="height:75vh;">
<iframe id="fileFrame" style="width:100%;height:100%;border:none;"></iframe>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.view-file').forEach(link=>{
    link.addEventListener('click', e=>{
        e.preventDefault();
        const req = link.dataset.req;
        const app = link.dataset.app;
        document.getElementById('fileFrame').src =
            `view_file.php?id=${req}&app=${app}`;

        const modal = new bootstrap.Modal(
            document.getElementById('fileModal')
        );
        modal.show();

        document.getElementById('fileModal')
        .addEventListener('hidden.bs.modal',()=>{
            location.reload();
        });
    });
});
</script>

</body>
</html>
