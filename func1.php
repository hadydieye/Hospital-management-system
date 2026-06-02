<?php
session_start();
include("include/config.php");

if(isset($_POST['docsub1'])){
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $dname = $_POST['username3'];
    $dpass = $_POST['password3'];
    $query = "SELECT username, password FROM doctb WHERE username = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $dname);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($dpass, $row['password'])) {
            $_SESSION['dname'] = $row['username'];
            session_regenerate_id(true);
            header("Location: doctor-panel.php");
            exit;
        }
    }
    echo "<script>alert('Nom d\'utilisateur ou mot de passe incorrect. Essayez encore !');
          window.location.href = 'login.php';</script>";
    mysqli_stmt_close($stmt);
}
?>
