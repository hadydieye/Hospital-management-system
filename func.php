<?php
session_start();
include("include/config.php");

if(isset($_POST['patsub'])){
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $email = $_POST['email'];
    $password = $_POST['password2'];
    $query = "SELECT pid, fname, lname, gender, contact, email, password FROM patreg WHERE email = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['pid'] = $row['pid'];
            $_SESSION['patient_name'] = $row['fname'] . " " . $row['lname'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];
            $_SESSION['gender'] = $row['gender'];
            $_SESSION['contact'] = $row['contact'];
            $_SESSION['email'] = $row['email'];
            session_regenerate_id(true);
            header("Location: patient-panel.php");
            exit;
        }
    }
    echo "<script>alert('Email ou mot de passe incorrect. Essayez encore !');
          window.location.href = 'login.php';</script>";
    mysqli_stmt_close($stmt);
}
?>
