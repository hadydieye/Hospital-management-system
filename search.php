<?php
session_start();
include("include/config.php");
if(isset($_POST['search_submit'])){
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
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
  </body>
</html>';
}

?>
