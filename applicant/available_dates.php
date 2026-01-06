<?php
include("../config/db.php");

$res = mysqli_query($conn, "
    SELECT DISTINCT slot_date 
    FROM appointment_slots
    WHERE is_available = 1
");

$dates = [];
while($r = mysqli_fetch_assoc($res)){
    $dates[] = $r['slot_date'];
}

echo json_encode($dates);
