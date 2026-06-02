<?php
session_start();
include('include/config.php');

if(isset($_POST['adsub'])){
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $username = $_POST['username1'];
    $password = $_POST['password2'];
    $query = "SELECT username, password FROM admintb WHERE username = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            session_regenerate_id(true);
            header("Location: admin-panel1.php");
            exit;
        }
    }
    echo "<script>alert('Nom d\'utilisateur ou mot de passe incorrect. Essayez encore !');
          window.location.href = 'login.php';</script>";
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

function display_docs()
{
    global $con;
    $query = "SELECT username, docFees, spec FROM doctb ORDER BY username";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_array($result)) {
        echo '<option value="'.htmlspecialchars($row['username']).'">'.htmlspecialchars($row['username']).'</option>';
    }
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
    $docFees   = $_POST['docFees'] ?? 0;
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
