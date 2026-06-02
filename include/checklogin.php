<?php
function check_login() {
    if (empty($_SESSION['pid']) && empty($_SESSION['dname']) && empty($_SESSION['username']) && empty($_SESSION['login'])) {
        session_destroy();
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    }
}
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
    if (empty($_SESSION['username'])) {
        session_destroy();
        session_regenerate_id(true);
        header("Location: index.php");
        exit;
    }
}
?>
