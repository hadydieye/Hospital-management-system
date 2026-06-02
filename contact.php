<?php
include("config.php");

if(isset($_POST['btnSubmit']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF échouée');
    }
    $name    = $_POST['txtName'];
    $email   = $_POST['txtEmail'];
    $contact = $_POST['txtPhone'];
    $message = $_POST['txtMsg'];

    $query = "INSERT INTO contact(name, email, contact, message) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $contact, $message);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0)
    {
        echo '<script type="text/javascript">';
        echo 'alert("Message envoyé avec succès !");';
        echo 'window.location.href = "contact.php";';
        echo '</script>';
    }
    mysqli_stmt_close($stmt);
}
?>
