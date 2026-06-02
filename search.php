<?php
session_start();
session_regenerate_id(true);
include("include/config.php");
include("include/checklogin.php");
check_doctor_auth();
if(isset($_POST['search_submit'])){
  if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $contact=$_POST['contact'];
  $docname = $_SESSION['dname'];
 $stmt = mysqli_prepare($con, "select * from appointmenttb where contact=? and doctor=?");
 mysqli_stmt_bind_param($stmt, "ss", $contact, $docname);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 echo '<!DOCTYPE html>
<html lang="fr">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body style="background-color:#342ac1;color:white;text-align:center;padding-top:50px;">
  <div class="container" style="text-align:left;">
  <center><h3>R&eacute;sultats de la recherche</h3></center><br>
  <table class="table table-hover">
  <thead>
    <tr>
      <th>Pr&eacute;nom</th>
      <th>Nom</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Date du RDV</th>
      <th>Heure du RDV</th>
    </tr>
  </thead>
  <tbody>
  ';
  while($row=mysqli_fetch_array($result)){
    $fname=$row['fname'];
    $lname=$row['lname'];
    $email=$row['email'];
    $contact=$row['contact'];
    $appdate=$row['appdate'];
    $apptime=$row['apptime'];
    echo '<tr>
      <td>'.htmlspecialchars($fname).'</td>
      <td>'.htmlspecialchars($lname).'</td>
      <td>'.htmlspecialchars($email).'</td>
      <td>'.htmlspecialchars($contact).'</td>
      <td>'.htmlspecialchars($appdate).'</td>
      <td>'.htmlspecialchars($apptime).'</td>
    </tr>';
  }
  mysqli_stmt_close($stmt);
echo '</tbody></table></div> 
<div><a href="doctor-panel.php" class="btn btn-light">Retour</a></div>
<!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>';
}

?>
