<?php
session_start();
include("include/config.php");

if(isset($_POST['patsub1'])){
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $fname     = $_POST['fname'];
    $lname     = $_POST['lname'];
    $gender    = $_POST['gender'];
    $email     = $_POST['email'];
    $contact   = $_POST['contact'];
    $password  = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password !== $cpassword){
        header("Location: error1.php");
        exit;
    }

    if (!preg_match('/^\+224[0-9]{9}$/', $contact)) {
        echo "<script>alert('Numéro de téléphone invalide. Il doit commencer par +224 suivi de 9 chiffres.');
              window.location.href='login.php';</script>";
        exit;
    }

    $check_query = "SELECT email FROM patreg WHERE email = ?";
    $check_stmt = mysqli_prepare($con, $check_query);
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        echo "<script>alert('Cet email est déjà enregistré. Veuillez en utiliser un autre.');
              window.location.href='login.php';</script>";
        mysqli_stmt_close($check_stmt);
        exit;
    }
    mysqli_stmt_close($check_stmt);

    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO patreg(fname, lname, gender, email, contact, password, cpassword) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "sssssss", $fname, $lname, $gender, $email, $contact, $pass_hash, $pass_hash);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['username'] = $fname . " " . $lname;
        $_SESSION['fname']    = $fname;
        $_SESSION['lname']    = $lname;
        $_SESSION['gender']   = $gender;
        $_SESSION['contact']  = $contact;
        $_SESSION['email']    = $email;
        $_SESSION['pid']      = mysqli_insert_id($con);
        session_regenerate_id(true);
        header("Location: admin-panel.php");
        exit;
    }
    else {
        echo "<script>alert('Échec de l\'inscription. Veuillez réessayer !');
              window.location.href = 'login.php';</script>";
        exit;
    }
    mysqli_stmt_close($stmt);
}

if(isset($_POST['update_data']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $contact = $_POST['contact'];
    $status  = $_POST['status'];
    $query = "UPDATE appointmenttb SET payment = ? WHERE contact = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ss", $status, $contact);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) > 0)
        header("Location: updated.php");
    mysqli_stmt_close($stmt);
}

if(isset($_POST['doc_sub']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $doctor    = $_POST['doctor'];
    $dpassword = $_POST['dpassword'];
    $demail    = $_POST['demail'];
    $spec      = $_POST['special'] ?? '';
    $docFees   = $_POST['docFees'];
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
