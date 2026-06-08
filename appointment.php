<?php
session_start();
include("include/config.php");

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die('Validation CSRF échouée');
}

$pid     = $_SESSION['pid'] ?? 0;
$fname   = $_POST['fname']           ?? '';
$lname   = $_POST['lname']           ?? '';
$email   = $_POST['email']           ?? '';
$contact = $_POST['contact']         ?? '';
$doctor  = $_POST['doctor']          ?? '';
$docFees = $_POST['docFees']         ?? 0;
$appdate = $_POST['appdate']         ?? '';
$apptime = $_POST['apptime']         ?? '';
$payment = $_POST['payment']         ?? 'unpaid';

$check_query = "SELECT apptime FROM appointmenttb WHERE doctor = ? AND appdate = ? AND apptime = ?";
$check_stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($check_stmt, "sss", $doctor, $appdate, $apptime);
mysqli_stmt_execute($check_stmt);
mysqli_stmt_store_result($check_stmt);

if (mysqli_stmt_num_rows($check_stmt) == 0) {
    mysqli_stmt_close($check_stmt);

    $query = "INSERT INTO appointmenttb (pid, fname, lname, gender, email, contact, doctor, docFees, appdate, apptime, userStatus, doctorStatus, payment)
              SELECT pid, fname, lname, gender, email, contact, ?, ?, ?, ?, 1, 1, ?
              FROM patreg WHERE pid = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "sdsssi", $doctor, $docFees, $appdate, $apptime, $payment, $pid);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "<script>alert('Rendez-vous créé avec succès !'); window.location.href='patient-panel.php';</script>";
    } else {
        echo "<script>alert('Impossible de traiter votre demande. Veuillez réessayer !'); window.location.href='patient-panel.php';</script>";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "<script>alert('Le médecin n\'est pas disponible à cette heure. Veuillez choisir un autre créneau !'); window.location.href='patient-panel.php';</script>";
    mysqli_stmt_close($check_stmt);
}
?>
