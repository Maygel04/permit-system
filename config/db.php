<?php
// START SESSION ONLY IF NOT STARTED
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "permit_system");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
