<?php
include("../config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'officer') {
    die("Unauthorized access.");
}

$req_id = (int)($_GET['id'] ?? 0);
$app_id = (int)($_GET['app'] ?? 0);

if ($req_id === 0 || $app_id === 0) {
    die("Invalid request.");
}

/* GET FILE */
$res = mysqli_query($conn, "
    SELECT file_name
    FROM uploads
    WHERE requirement_id = $req_id
      AND application_id = $app_id
    LIMIT 1
");

$file = mysqli_fetch_assoc($res);

if (!$file || !$file['file_name']) {
    die("File not found.");
}

/* MARK AS VIEWED */
mysqli_query($conn, "
    UPDATE uploads
    SET viewed = 1
    WHERE requirement_id = $req_id
      AND application_id = $app_id
");

/* FILE PATH */
$filePath = "../uploads/" . $file['file_name'];

if (!file_exists($filePath)) {
    die("File missing on server.");
}

/* OPEN FILE */
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"" . basename($filePath) . "\"");
readfile($filePath);
exit;
