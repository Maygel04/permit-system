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
$msg = "";

/* =======================
   HANDLE FORM SUBMIT
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['permit_type'])) {
        $msg = "Please select a permit type.";
    } else {

        $permit_type = (int)$_POST['permit_type'];

        // INSERT APPLICATION
        $insert = mysqli_query($conn, "
            INSERT INTO applications (applicant_id, permit_type_id, status)
            VALUES ($uid, $permit_type, 'pending')
        ");

        if (!$insert) {
            die("DATABASE ERROR: " . mysqli_error($conn));
        }

        // REDIRECT TO UPLOAD PAGE
        header("Location: upload.php");
        exit;
    }
}

/* =======================
   FETCH PERMIT TYPES
======================= */
$types = mysqli_query($conn, "SELECT * FROM permit_types");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply for Building Permit</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- PROFESSIONAL FONT -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* GLOBAL */
body{
    background:#f4f6f9;
    font-family:'Inter', sans-serif;
    color:#212529;
}

/* CARD */
.card{
    border-radius:18px;
}

/* PAGE TITLE */
.page-title{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

/* LABEL */
.form-label{
    font-size:14px;
    font-weight:500;
    margin-bottom:6px;
}

/* INPUT GROUP */
.input-group-lg .form-select,
.input-group-lg .input-group-text{
    height:54px;
    font-size:15px;
}

/* SELECT */
.form-select{
    border-radius:12px;
    font-weight:500;
}

.form-select:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 0.2rem rgba(13,110,253,.15);
}

/* ICON */
.input-group-text{
    background:#fff;
    border-radius:12px 0 0 12px;
}

/* INFO BOX */
.info-box{
    background:#e7f8ff;
    border-left:4px solid #0dcaf0;
    border-radius:12px;
    font-size:14px;
}

/* BUTTONS */
.btn-primary{
    height:52px;
    font-size:15px;
    font-weight:500;
    border-radius:12px;
}

.btn-outline-secondary{
    height:48px;
    font-size:14px;
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="text-center page-title">
<i class="bi bi-file-earmark-plus"></i>
Apply for Building Permit
</h4>

<?php if($msg!=""){ ?>
<div class="alert alert-danger">
<i class="bi bi-exclamation-circle"></i> <?= $msg ?>
</div>
<?php } ?>

<form method="POST">

<!-- PERMIT TYPE -->
<div class="mb-3">
    <label class="form-label">Select Permit Type</label>

    <div class="input-group input-group-lg">
        <span class="input-group-text">
            <i class="bi bi-building text-primary"></i>
        </span>

        <select name="permit_type" class="form-select" required>
            <option value="" disabled selected>
                -- Choose Permit Type --
            </option>

            <?php while($t = mysqli_fetch_assoc($types)){ ?>
                <option value="<?= $t['id'] ?>">
                    <?= htmlspecialchars($t['type_name']) ?>
                </option>
            <?php } ?>
        </select>
    </div>
</div>

<!-- INFO -->
<div class="info-box p-3 mb-3">
<i class="bi bi-info-circle"></i>
After selecting the permit type, the system will automatically generate
the required document checklist.
</div>

<button type="submit" class="btn btn-primary w-100">
<i class="bi bi-arrow-right-circle"></i> Continue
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
