<?php
function check_patient_auth() {
    if (empty($_SESSION['pid'])) {
        session_destroy();
        session_regenerate_id(true);
        header("Location: index1.php");
        exit;
    }
}
function check_doctor_auth() {
    if (empty($_SESSION['dname'])) {
        session_destroy();
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    }
}
function check_admin_auth() {
    if (empty($_SESSION['admin_name'])) {
        session_destroy();
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    }
}
?>
