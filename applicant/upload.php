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
$success = "";

/* =======================
   GET ACTIVE APPLICATION
======================= */
$appRes = mysqli_query($conn, "
    SELECT id, permit_type_id 
    FROM applications
    WHERE applicant_id = $uid
    ORDER BY created_at DESC
    LIMIT 1
");

$app = mysqli_fetch_assoc($appRes);

if (!$app) {
    header("Location: apply.php");
    exit;
}

$app_id = $app['id'];
$permit_type_id = $app['permit_type_id'];

/* =======================
   GET REQUIREMENTS
======================= */
$requirements = mysqli_query($conn, "
    SELECT * FROM requirements
    WHERE permit_type_id = $permit_type_id
");

/* =======================
   HANDLE FILE UPLOAD
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $uploaded = false;

    while ($req = mysqli_fetch_assoc($requirements)) {

        $req_id = $req['id'];

        // if no file selected, skip safely
        if (
            !isset($_FILES['file_'.$req_id]) ||
            $_FILES['file_'.$req_id]['error'] !== UPLOAD_ERR_OK
        ) {
            continue;
        }

        $file = $_FILES['file_'.$req_id];
        $allowed = explode(',', $req['allowed_file']);
        $maxSize = $req['max_size'];

        $filename = time() . "_" . basename($file['name']);
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $file['size'];

        // validate file type
        if (!in_array($filetype, $allowed)) {
            $msg = "Invalid file type for {$req['requirement_name']}";
            break;
        }

        // validate file size
        if ($filesize > $maxSize) {
            $msg = "File size exceeded for {$req['requirement_name']}";
            break;
        }

        // ensure upload directory exists
        if (!is_dir("../uploads")) {
            mkdir("../uploads", 0777, true);
        }

        move_uploaded_file($file['tmp_name'], "../uploads/".$filename);

        // INSERT INTO uploads table
        mysqli_query($conn, "
            INSERT INTO uploads 
            (application_id, requirement_id, file_name, file_type, file_size)
            VALUES
            ($app_id, $req_id, '$filename', '$filetype', $filesize)
        ");

        $uploaded = true;
    }

    if ($uploaded && $msg == "") {
        $success = "Documents uploaded successfully.";
    }

    // reset pointer for UI display
    mysqli_data_seek($requirements, 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Required Documents</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">


<!-- GLOBAL STYLE -->
<link rel="stylesheet" href="../assets/css/style.css">
</head>


<style>
body{
    background:#f4f6f9;
    font-family:'Inter', sans-serif;
}
.card{
    border-radius:18px;
}
.badge{
    font-size:13px;
    margin-right:6px;
}
.form-control-lg{
    border-radius:12px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="text-center mb-3">
<i class="bi bi-cloud-upload"></i>
Upload Required Documents
</h4>

<?php if($msg!=""){ ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php } ?>

<?php if($success!=""){ ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<?php
while ($req = mysqli_fetch_assoc($requirements)) {
    $accept = '.' . str_replace(',', ',.', $req['allowed_file']);
    $maxMB  = round($req['max_size'] / 1048576);
?>
<div class="mb-4">
    <label class="form-label fw-semibold">
        <?= htmlspecialchars($req['requirement_name']) ?>
    </label>

    <div class="mb-1">
        <span class="badge bg-info">
            Allowed: <?= strtoupper($req['allowed_file']) ?>
        </span>
        <span class="badge bg-secondary">
            Max: <?= $maxMB ?>MB
        </span>
    </div>

    <input type="file"
           name="file_<?= $req['id'] ?>"
           class="form-control form-control-lg"
           accept="<?= $accept ?>">

    <div class="form-text">
        Upload <?= strtoupper($req['allowed_file']) ?> file only.
    </div>
</div>
<?php } ?>

<button type="submit" class="btn btn-primary w-100 py-2">
<i class="bi bi-upload"></i> Upload Documents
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
