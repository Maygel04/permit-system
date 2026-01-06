<?php
include("../config/db.php");

$res = mysqli_query($conn,"SELECT holiday_date, description FROM holidays");

$events = [];
while($row = mysqli_fetch_assoc($res)){
    $events[] = [
        "title" => $row['description'],
        "start" => $row['holiday_date'],
        "allDay" => true,
        "backgroundColor" => "#dc3545",
        "borderColor" => "#dc3545"
    ];
}

echo json_encode($events);
