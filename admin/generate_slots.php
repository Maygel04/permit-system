<?php
include("../config/db.php");

// CONFIG
$startDate = '2026-01-01';
$endDate   = '2026-01-31';

$timeSlots = [
    '08:00 AM','09:00 AM','10:00 AM','11:00 AM',
    '01:00 PM','02:00 PM','03:00 PM','04:00 PM'
];

$current = strtotime($startDate);
$end     = strtotime($endDate);

while ($current <= $end) {

    $date = date('Y-m-d', $current);

    foreach ($timeSlots as $time) {

        // CHECK IF SLOT EXISTS
        $check = mysqli_query($conn, "
            SELECT id FROM appointment_slots
            WHERE slot_date = '$date'
            AND time_slot = '$time'
        ");

        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "
                INSERT INTO appointment_slots
                (slot_date, time_slot, is_available)
                VALUES ('$date', '$time', 1)
            ");
        }
    }

    $current = strtotime("+1 day", $current);
}

echo "Appointment slots generated successfully.";
