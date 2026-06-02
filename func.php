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
            $_SESSION['username'] = $row['fname'] . " " . $row['lname'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];
            $_SESSION['gender'] = $row['gender'];
            $_SESSION['contact'] = $row['contact'];
            $_SESSION['email'] = $row['email'];
            session_regenerate_id(true);
            header("Location: admin-panel.php");
            exit;
        }
    }
    echo "<script>alert('Email ou mot de passe incorrect. Essayez encore !');
          window.location.href = 'login.php';</script>";
    mysqli_stmt_close($stmt);
}

if(isset($_POST['doc_sub']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $doctor = $_POST['doctor'];
    $dpassword = $_POST['dpassword'];
    $demail = $_POST['demail'];
    $spec = $_POST['special'] ?? '';
    $docFees = $_POST['docFees'];
    $pass_hash = password_hash($dpassword, PASSWORD_DEFAULT);
    $query = "INSERT INTO doctb(username, password, email, spec, docFees) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ssssd", $doctor, $pass_hash, $demail, $spec, $docFees);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) > 0)
        header("Location: adddoc.php");
    mysqli_stmt_close($stmt);
}
?>
