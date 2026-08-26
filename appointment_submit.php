<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: home.php#appointment');
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$department = trim($_POST['department'] ?? '');
$doctorId = isset($_POST['doctor_id']) && $_POST['doctor_id'] !== '' ? (int)$_POST['doctor_id'] : null;
$appointmentDate = $_POST['appointment_date'] ?? '';
$appointmentTime = $_POST['appointment_time'] ?? '';
$reason = trim($_POST['reason'] ?? '');

$errors = [];

if ($fullName === '') $errors[] = 'Full name is required.';
if ($phone === '') $errors[] = 'Phone number is required.';
if ($department === '') $errors[] = 'Please select a department.';
if ($appointmentDate === '') $errors[] = 'Please select an appointment date.';
if ($appointmentTime === '') $errors[] = 'Please select a time slot.';

if ($appointmentDate !== '') {
    $date = DateTime::createFromFormat('Y-m-d', $appointmentDate);
    if (!$date || $date->format('Y-m-d') !== $appointmentDate) {
        $errors[] = 'Please select a valid appointment date.';
    } elseif ($appointmentDate < date('Y-m-d')) {
        $errors[] = 'Appointment date cannot be in the past.';
    }
}

if ($doctorId !== null) {
    $doctorStmt = $pdo->prepare("SELECT d.id FROM doctors d WHERE d.id = ?");
    $doctorStmt->execute([$doctorId]);
    if (!$doctorStmt->fetchColumn()) {
        $errors[] = 'The selected doctor is not available.';
    }
}

if (!$errors && $doctorId !== null) {
    $duplicateStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM appointments
         WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
         AND status = 'Scheduled'"
    );
    $duplicateStmt->execute([$doctorId, $appointmentDate, $appointmentTime]);
    if ((int)$duplicateStmt->fetchColumn() > 0) {
        $errors[] = 'The selected doctor is already booked for that date and time.';
    }
}

if ($errors) {
    $_SESSION['appointment_error'] = implode(' ', $errors);
    header('Location: home.php#appointment');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO appointments
        (full_name, phone, department, doctor_id, appointment_date, appointment_time, reason, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Scheduled')"
    );
    $stmt->execute([
        $fullName,
        $phone,
        $department,
        $doctorId,
        $appointmentDate,
        $appointmentTime,
        $reason !== '' ? $reason : null
    ]);

    $_SESSION['appointment_success'] = 'Your appointment has been booked successfully. Your appointment ID is #' . $pdo->lastInsertId() . '.';
} catch (PDOException $e) {
    $_SESSION['appointment_error'] = 'Unable to save the appointment right now. Please try again.';
}

header('Location: home.php#appointment');
exit;
