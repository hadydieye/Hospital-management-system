<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<title>D&eacute;tails du patient</title>
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

</head>
<body>
<?php
include("newfunc.php");
include("include/checklogin.php");
check_admin_auth();

if(isset($_POST['app_search_submit']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF &eacute;chou&eacute;e');
    }
	$contact=$_POST['app_contact'];
	$stmt = mysqli_prepare($con, "select * from appointmenttb where contact=?");
    mysqli_stmt_bind_param($stmt, "s", $contact);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row=mysqli_fetch_array($result);
    if(!$row || ($row['fname']=="" && $row['lname']=="" && $row['email']=="" && $row['contact']=="" && $row['doctor']=="" && $row['docFees']=="" && $row['appdate']=="" && $row['apptime']=="")){
        echo "<script> alert('Aucune entr&eacute;e trouv&eacute;e! Veuillez entrer des d&eacute;tails valides'); 
              window.location.href = 'admin-panel.php#list-doc';</script>";
    }
    else {
        echo "<div class='container-fluid' style='margin-top:50px;'>
    <div class='card'>
    <div class='card-body' style='background-color:#342ac1;color:#ffffff;'>
  <table class='table table-hover'>
    <thead>
      <tr>
        <th scope='col'>Pr&eacute;nom</th>
        <th scope='col'>Nom</th>
        <th scope='col'>Email</th>
        <th scope='col'>Contact</th>
        <th scope='col'>M&eacute;decin</th>
        <th scope='col'>Honoraires</th>
        <th scope='col'>Date du RDV</th>
        <th scope='col'>Heure du RDV</th>
        <th scope='col'>Statut du RDV</th>
      </tr>
    </thead>
    <tbody>";
   
          $fname = htmlspecialchars($row['fname']);
          $lname = htmlspecialchars($row['lname']);
          $email = htmlspecialchars($row['email']);
          $contact = htmlspecialchars($row['contact']);
          $doctor = htmlspecialchars($row['doctor']);
          $docFees = htmlspecialchars($row['docFees']);
          $appdate = htmlspecialchars($row['appdate']);
          $apptime = htmlspecialchars($row['apptime']);
          if(($row['userStatus']==1) && ($row['doctorStatus']==1))  
                    {
                      $appstatus = "Actif";
                    }
                    if(($row['userStatus']==0) && ($row['doctorStatus']==1))  
                    {
                      $appstatus = "Annul&eacute; par le patient";
                    }

                    if(($row['userStatus']==1) && ($row['doctorStatus']==0))  
                    {
                      $appstatus = "Annul&eacute; par le m&eacute;decin";
                    }
          echo "<tr>
            <td>".htmlspecialchars($fname)."</td>
            <td>".htmlspecialchars($lname)."</td>
            <td>".htmlspecialchars($email)."</td>
            <td>".htmlspecialchars($contact)."</td>
            <td>".htmlspecialchars($doctor)."</td>
            <td>".number_format($docFees, 0, ',', ' ')." GNF</td>
            <td>".htmlspecialchars($appdate)."</td>
            <td>".htmlspecialchars($apptime)."</td>
            <td>".htmlspecialchars($appstatus)."</td>
          </tr>";
    echo "</tbody></table><center><a href='admin-panel.php' class='btn btn-light'>Retour au tableau de bord</a></div></center></div></div></div>";
  }
    mysqli_stmt_close($stmt);
  }
	
?>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script> 
</body>
</html>
