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

/* =======================
   GET LATEST APPLICATION
======================= */
$appRes = mysqli_query($conn, "
    SELECT * FROM applications
    WHERE applicant_id = $uid
    ORDER BY created_at DESC
    LIMIT 1
");
$app = mysqli_fetch_assoc($appRes);

if (!$app || $app['status'] !== 'complete') {
    header("Location: appointment.php");
    exit;
}

$msg = "";

/* =======================
   HANDLE BOOKING
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $slot_id = (int)($_POST['slot_id'] ?? 0);

    if ($slot_id === 0) {
        $msg = "Please select a date and time slot.";
    } else {

        $slotRes = mysqli_query($conn, "
            SELECT * FROM appointment_slots
            WHERE id = $slot_id AND is_available = 1
        ");

        if (mysqli_num_rows($slotRes) === 0) {
            $msg = "Selected time slot is no longer available.";
        } else {

            $slot = mysqli_fetch_assoc($slotRes);

            mysqli_query($conn, "
                INSERT INTO appointments
                (application_id, slot_id, appointment_date, appointment_time)
                VALUES
                ({$app['id']}, {$slot['id']}, '{$slot['slot_date']}', '{$slot['time_slot']}')
            ");

            mysqli_query($conn, "
                UPDATE appointment_slots
                SET is_available = 0
                WHERE id = {$slot['id']}
            ");

            $_SESSION['success'] = "Appointment booked successfully.";
            header("Location: dashboard.php");
            exit;
        }
    }
}

/* =======================
   FETCH HOLIDAYS (ADMIN SET)
======================= */
$holidayDates = [];
$res = mysqli_query($conn,"SELECT holiday_date FROM holidays");
while($h = mysqli_fetch_assoc($res)){
    $holidayDates[] = $h['holiday_date'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>
body{
    background:#f4f6f9;
    font-family:'Inter', sans-serif;
}
.card{ border-radius:18px; }

/* 🔥 CALENDAR STYLES (AWAT SA IMAGE) */
.fc-daygrid-day.available{
    background:#7cb342 !important;
    color:#fff;
    font-weight:600;
}
.fc-daygrid-day.holiday{
    background:#e53935 !important;
    color:#fff;
    opacity:0.7;
}
.fc-daygrid-day.disabled{
    background:#eeeeee !important;
    color:#999;
}
.fc-daygrid-day:hover{
    cursor:pointer;
    filter:brightness(0.95);
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow-lg">
<div class="card-body p-4">

<h4 class="text-center mb-4">
<i class="bi bi-calendar-plus"></i> Book Appointment
</h4>

<?php if($msg!=""){ ?>
<div class="alert alert-danger">
<i class="bi bi-exclamation-circle"></i> <?= $msg ?>
</div>
<?php } ?>

<form method="POST">

<!-- 📆 CALENDAR -->
<div id="calendar"></div>

<hr>

<!-- TIME -->
<div class="mb-3">
<label class="form-label fw-semibold">Select Time</label>
<select id="timeSelect" class="form-select form-select-lg">
    <option value="">-- Choose Time Slot --</option>
</select>
</div>

<input type="hidden" name="slot_id" id="slot_id">

<button class="btn btn-success w-100 py-2">
<i class="bi bi-check-circle"></i> Confirm Appointment
</button>

<a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">
<i class="bi bi-arrow-left"></i> Back to Dashboard
</a>

</form>

<!-- LEGEND -->
<div class="mt-3 text-center">
<span class="badge bg-success">Available</span>
<span class="badge bg-danger">Holiday</span>
<span class="badge bg-secondary">No Slots</span>
</div>

</div>
</div>

</div>
</div>
</div>

<script>
const holidayDates = <?= json_encode($holidayDates) ?>;
const timeSelect  = document.getElementById('timeSelect');
const slotInput   = document.getElementById('slot_id');

/* LOAD SLOTS */
function loadSlots(date){
    timeSelect.innerHTML = '<option>Loading...</option>';
    slotInput.value = '';

    fetch('load_slots.php?date=' + date)
    .then(res => res.json())
    .then(data => {
        let html = '<option value="">-- Choose Time Slot --</option>';
        if(data.length === 0){
            html += '<option disabled>No available slots</option>';
        }
        data.forEach(s => {
            html += `<option value="${s.id}">${s.time}</option>`;
        });
        timeSelect.innerHTML = html;
    });
}

timeSelect.addEventListener('change', function(){
    slotInput.value = this.value;
});

/* 📆 FULL CALENDAR */
document.addEventListener('DOMContentLoaded', function() {

fetch('available_dates.php')
.then(res => res.json())
.then(availableDates => {

    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        height: 'auto',
        fixedWeekCount:false,
        showNonCurrentDates:false,

        dayCellDidMount: function(info){
            const d = info.date.toISOString().split('T')[0];

            if(holidayDates.includes(d)){
                info.el.classList.add('holiday');
            } else if(availableDates.includes(d)){
                info.el.classList.add('available');
            } else {
                info.el.classList.add('disabled');
            }
        },

        dateClick: function(info){
            const d = info.dateStr;

            if(holidayDates.includes(d)){
                alert('Office is closed (Holiday).');
                return;
            }
            if(!availableDates.includes(d)){
                alert('No available slots on this date.');
                return;
            }

            loadSlots(d);
        }
    });

    calendar.render();
});
});
</script>

</body>
</html>
