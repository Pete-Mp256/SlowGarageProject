<?php
/**
 * PHP Form Processing
 * Receives the booking form via POST, validates it server-side,
 * and inserts it into the database using a prepared MySQLi statement.
 */
require_once 'includes/auth.php';
require_once 'includes/db_connect.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ---- Receive POST data ----
$car_make       = trim($_POST['car_make'] ?? '');
$car_model      = trim($_POST['car_model'] ?? '');
$plate_number   = trim(strtoupper($_POST['plate_number'] ?? ''));
$service_type   = trim($_POST['service_type'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$preferred_time = trim($_POST['preferred_time'] ?? '');
$notes          = trim($_POST['notes'] ?? '');

$errors = [];

// ---- Server-side validation (mirrors the client-side JS validation) ----
if ($car_make === '')     $errors[] = "Car make is required.";
if ($car_model === '')    $errors[] = "Car model is required.";
if ($plate_number === '') $errors[] = "Plate number is required.";

$allowed_services = [
    "Oil Change", "Brake Service", "Engine Diagnostics", "Tyre Replacement",
    "Wheel Alignment", "Full Service", "Bodywork & Paint", "Battery Replacement"
];
if (!in_array($service_type, $allowed_services, true)) {
    $errors[] = "Please select a valid service type.";
}

$today = date('Y-m-d');
if ($preferred_date === '' || $preferred_date < $today) {
    $errors[] = "Please choose a valid, future date.";
}
if ($preferred_time === '') {
    $errors[] = "Please choose a preferred time.";
}

if (!empty($errors)) {
    // Send the errors back to the dashboard via the session so they can be displayed
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['old_booking'] = $_POST;
    header("Location: dashboard.php#book");
    exit();
}

// ---- Insert into database (prepared statement -> MySQLi) ----
$stmt = $conn->prepare(
    "INSERT INTO appointments
        (user_id, car_make, car_model, plate_number, service_type, preferred_date, preferred_time, notes)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    "isssssss",
    $user_id, $car_make, $car_model, $plate_number, $service_type, $preferred_date, $preferred_time, $notes
);

if ($stmt->execute()) {
    $_SESSION['booking_success'] = "Appointment booked for {$car_make} {$car_model} on " . date('D, d M Y', strtotime($preferred_date)) . ".";
} else {
    $_SESSION['booking_errors'] = ["Something went wrong while saving your appointment. Please try again."];
}
$stmt->close();

header("Location: dashboard.php#book");
exit();
