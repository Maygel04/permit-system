<?php
include("../config/db.php");

$date = $_GET['date'] ?? '';

$res = mysqli_query($conn, "
    SELECT id, time_slot
    FROM appointment_slots
    WHERE slot_date = '$date'
    AND is_available = 1
    ORDER BY time_slot
");

$data = [];
while($r = mysqli_fetch_assoc($res)){
    $data[] = [
        'id' => $r['id'],
        'time' => $r['time_slot']
    ];
}

echo json_encode($data);
