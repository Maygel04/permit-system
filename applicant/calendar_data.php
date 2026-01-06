<?php
include("../config/db.php");

$events = [];

/* 🔴 HOLIDAYS */
$h = mysqli_query($conn,"SELECT * FROM holidays");
while($r = mysqli_fetch_assoc($h)){
    $events[] = [
        "title" => "Holiday",
        "start" => $r['holiday_date'],
        "color" => "#dc3545"
    ];
}

/* 🟢 AVAILABLE SLOTS */
$s = mysqli_query($conn,"
    SELECT DISTINCT slot_date 
    FROM appointment_slots
    WHERE is_available = 1
");

while($r = mysqli_fetch_assoc($s)){
    $events[] = [
        "title" => "Available",
        "start" => $r['slot_date'],
        "color" => "#198754"
    ];
}

echo json_encode($events);
