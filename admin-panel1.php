<!DOCTYPE html>
<?php 
session_start();
session_regenerate_id(true);
include('include/checklogin.php');
include("include/config.php");
check_admin_auth();
include('newfunc.php');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

if(isset($_POST['docsub']))
{
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $doctor=$_POST['doctor'];
  $dpassword=$_POST['dpassword'];
  $demail=$_POST['demail'];
  $spec=$_POST['special'];
  $docFees=$_POST['docFees'];
  $pass_hash = password_hash($dpassword, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($con, "insert into doctb(username,password,email,spec,docFees)values(?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "sssss", $doctor, $pass_hash, $demail, $spec, $docFees);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_affected_rows($stmt) > 0;
  mysqli_stmt_close($stmt);
  if($result)
    {
      echo "<script>alert('M&eacute;decin ajout&eacute; avec succ&egrave;s!');</script>";
  }
}


if(isset($_POST['docsub1']))
{
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $demail=$_POST['demail'];
  $stmt = mysqli_prepare($con, "delete from doctb where email=?");
  mysqli_stmt_bind_param($stmt, "s", $demail);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_affected_rows($stmt) > 0;
  mysqli_stmt_close($stmt);
  if($result)
    {
      echo "<script>alert('M&eacute;decin supprim&eacute; avec succ&egrave;s!');</script>";
  }
  else{
    echo "<script>alert('Impossible de supprimer!');</script>";
  }
}

?>
<html lang="fr">
  <head>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">

  <a class="navbar-brand" href="#"><i class="fa fa-user-plus" aria-hidden="true"></i> Smart Hospital </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <script>
    var check = function() {
  if (document.getElementById('dpassword').value ==
    document.getElementById('cdpassword').value) {
    document.getElementById('message').style.color = '#5dd05d';
    document.getElementById('message').innerHTML = 'Correspond';
  } else {
    document.getElementById('message').style.color = '#f55252';
    document.getElementById('message').innerHTML = 'Ne correspond pas';
  }
}

    function alphaOnly(event) {
  var key = event.keyCode;
  return ((key >= 65 && key <= 90) || key == 8 || key == 32);
};
  </script>

  <style >
    .bg-primary {
    background: -webkit-linear-gradient(left, #3931af, #00c6ff);
}

.col-md-4{
  max-width:20% !important;
}

.list-group-item.active {
    z-index: 2;
    color: #fff;
    background-color: #342ac1;
    border-color: #007bff;
}
.text-primary {
    color: #342ac1!important;
}

#cpass {
  display: -webkit-box;
}

#list-app{
  font-size:15px;
}

.btn-primary{
  background-color: #3c50c1;
  border-color: #3c50c1;
}
  </style>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
     <ul class="navbar-nav mr-auto">
       <li class="nav-item">
        <a class="nav-link" href="logout1.php"><i class="fa fa-sign-out" aria-hidden="true"></i>D&eacute;connexion</a>
      </li>
       <li class="nav-item">
        <a class="nav-link" href="#"></a>
      </li>
    </ul>
  </div>
</nav>
  </head>
  <style type="text/css">
    button:hover{cursor:pointer;}
    #inputbtn:hover{cursor:pointer;}
  </style>
  <body style="padding-top:50px;">
   <div class="container-fluid" style="margin-top:50px;">
    <h3 style = "margin-left: 40%; padding-bottom: 20px;font-family: 'IBM Plex Sans', sans-serif;"> Bienvenue, R&eacute;ceptionniste </h3>
    <div class="row">
  <div class="col-md-4" style="max-width:25%;margin-top: 3%;">
    <div class="list-group" id="list-tab" role="tablist">
      <a class="list-group-item list-group-item-action active" id="list-dash-list" data-toggle="list" href="#list-dash" role="tab" aria-controls="home">Tableau de bord</a>
      <a class="list-group-item list-group-item-action" href="#list-doc" id="list-doc-list"  role="tab"    aria-controls="home" data-toggle="list">Liste des m&eacute;decins</a>
      <a class="list-group-item list-group-item-action" href="#list-pat" id="list-pat-list"  role="tab" data-toggle="list" aria-controls="home">Liste des patients</a>
      <a class="list-group-item list-group-item-action" href="#list-app" id="list-app-list"  role="tab" data-toggle="list" aria-controls="home">D&eacute;tails des RDV</a>
      <a class="list-group-item list-group-item-action" href="#list-pres" id="list-pres-list"  role="tab" data-toggle="list" aria-controls="home">Liste des ordonnances</a>
      <a class="list-group-item list-group-item-action" href="#list-settings" id="list-adoc-list"  role="tab" data-toggle="list" aria-controls="home">Ajouter un m&eacute;decin</a>
      <a class="list-group-item list-group-item-action" href="#list-settings1" id="list-ddoc-list"  role="tab" data-toggle="list" aria-controls="home">Supprimer un m&eacute;decin</a>
      <a class="list-group-item list-group-item-action" href="#list-mes" id="list-mes-list"  role="tab" data-toggle="list" aria-controls="home">Messages</a>
      
    </div><br>
  </div>
  <div class="col-md-8" style="margin-top: 3%;">
    <div class="tab-content" id="nav-tabContent" style="width: 950px;">



      <div class="tab-pane fade show active" id="list-dash" role="tabpanel" aria-labelledby="list-dash-list">
        <div class="container-fluid container-fullw bg-white" >
              <div class="row">
               <div class="col-sm-4">
                  <div class="panel panel-white no-radius text-center">
                    <div class="panel-body">
                      <span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-users fa-stack-1x fa-inverse"></i> </span>
                      <h4 class="StepTitle" style="margin-top: 5%;">Liste des m&eacute;decins</h4>
                      <script>
                        function clickDiv(id) {
                          document.querySelector(id).click();
                        }
                      </script> 
                      <p class="links cl-effect-1">
                        <a href="#list-doc" onclick="clickDiv('#list-doc-list')">
                          Voir les m&eacute;decins
                        </a>
                      </p>
                    </div>
                  </div>
                </div>

                <div class="col-sm-4" style="left: -3%">
                  <div class="panel panel-white no-radius text-center">
                    <div class="panel-body" >
                      <span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-users fa-stack-1x fa-inverse"></i> </span>
                      <h4 class="StepTitle" style="margin-top: 5%;">Liste des patients</h4>
                      
                      <p class="cl-effect-1">
                        <a href="#app-hist" onclick="clickDiv('#list-pat-list')">
                          Voir les patients
                        </a>
                      </p>
                    </div>
                  </div>
                </div>
               

                <div class="col-sm-4">
                  <div class="panel panel-white no-radius text-center">
                    <div class="panel-body" >
                      <span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-paperclip fa-stack-1x fa-inverse"></i> </span>
                      <h4 class="StepTitle" style="margin-top: 5%;">D&eacute;tails des RDV</h4>
                    
                      <p class="cl-effect-1">
                        <a href="#app-hist" onclick="clickDiv('#list-app-list')">
                          Voir les RDV
                        </a>
                      </p>
                    </div>
                  </div>
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4" style="left: 13%;margin-top: 5%;">
                  <div class="panel panel-white no-radius text-center">
                    <div class="panel-body" >
                      <span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-list-ul fa-stack-1x fa-inverse"></i> </span>
                      <h4 class="StepTitle" style="margin-top: 5%;">Liste des ordonnances</h4>
                    
                      <p class="cl-effect-1">
                        <a href="#list-pres" onclick="clickDiv('#list-pres-list')">
                          Voir les ordonnances
                        </a>
                      </p>
                    </div>
                  </div>
                </div>


                <div class="col-sm-4" style="left: 18%;margin-top: 5%">
                  <div class="panel panel-white no-radius text-center">
                    <div class="panel-body" >
                      <span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-plus fa-stack-1x fa-inverse"></i> </span>
                      <h4 class="StepTitle" style="margin-top: 5%;">G&eacute;rer les m&eacute;decins</h4>
                    
                      <p class="cl-effect-1">
                        <a href="#app-hist" onclick="clickDiv('#list-adoc-list')">Ajouter</a>
                        &nbsp|
                        <a href="#app-hist" onclick="clickDiv('#list-ddoc-list')">
                          Supprimer
                        </a>
                      </p>
                    </div>
                  </div>
                </div>
                </div>
                        
              </div>
            </div>
      





      <div class="tab-pane fade" id="list-doc" role="tabpanel" aria-labelledby="list-home-list">
               

              <div class="col-md-8">
      <form class="form-group" action="doctorsearch.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="row">
        <div class="col-md-10"><input type="text" name="doctor_contact" placeholder="Entrez l'email" class = "form-control"></div>
        <div class="col-md-2"><input type="submit" name="doctor_search_submit" class="btn btn-primary" value="Rechercher"></div></div>
      </form>
    </div>
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th scope="col">M&eacute;decin</th>
                    <th scope="col">Sp&eacute;cialit&eacute;</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mot de passe</th>
                    <th scope="col">Honoraires</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    global $con;
                    $stmt = mysqli_prepare($con, "select * from doctb");
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                      $username = htmlspecialchars($row['username']);
                      $spec = htmlspecialchars($row['spec']);
                      $email = htmlspecialchars($row['email']);

                      $docFees = htmlspecialchars($row['docFees']);
                      
                      echo "<tr>
                        <td>$username</td>
                        <td>$spec</td>
                        <td>$email</td>
                        <td>********</td>
                        <td><?php echo number_format($docFees, 0, ',', ' ');?> GNF</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
        <br>
      </div>
    

    <div class="tab-pane fade" id="list-pat" role="tabpanel" aria-labelledby="list-pat-list">

       <div class="col-md-8">
      <form class="form-group" action="patientsearch.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="row">
        <div class="col-md-10"><input type="text" name="patient_contact" placeholder="Entrez le contact" class = "form-control"></div>
        <div class="col-md-2"><input type="submit" name="patient_search_submit" class="btn btn-primary" value="Rechercher"></div></div>
      </form>
    </div>
        
              <table class="table table-hover">
                <thead>
                  <tr>
                  <th scope="col">ID Patient</th>
                    <th scope="col">Pr&eacute;nom</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Genre</th>
                    <th scope="col">Email</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Mot de passe</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    global $con;
                    $stmt = mysqli_prepare($con, "select * from patreg");
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                      $pid = htmlspecialchars($row['pid']);
                      $fname = htmlspecialchars($row['fname']);
                      $lname = htmlspecialchars($row['lname']);
                      $gender = htmlspecialchars($row['gender']);
                      $email = htmlspecialchars($row['email']);
                      $contact = htmlspecialchars($row['contact']);
                      
                      echo "<tr>
                        <td>$pid</td>
                        <td>$fname</td>
                        <td>$lname</td>
                        <td>$gender</td>
                        <td>$email</td>
                        <td>$contact</td>
                        <td>********</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
        <br>
      </div>


      <div class="tab-pane fade" id="list-pres" role="tabpanel" aria-labelledby="list-pres-list">

       <div class="col-md-8">
  
        <div class="row">
        
    
        
              <table class="table table-hover">
                <thead>
                  <tr>
                  <th scope="col">M&eacute;decin</th>
                    <th scope="col">ID Patient</th>
                    <th scope="col">ID RDV</th>
                    <th scope="col">Pr&eacute;nom</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Date du RDV</th>
                    <th scope="col">Heure du RDV</th>
                    <th scope="col">Maladie</th>
                    <th scope="col">Allergie</th>
                    <th scope="col">Ordonnance</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    global $con;
                    $stmt = mysqli_prepare($con, "select * from prestb");
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                      $doctor = htmlspecialchars($row['doctor']);
                      $pid = htmlspecialchars($row['pid']);
                      $ID = htmlspecialchars($row['ID']);
                      $fname = htmlspecialchars($row['fname']);
                      $lname = htmlspecialchars($row['lname']);
                      $appdate = htmlspecialchars($row['appdate']);
                      $apptime = htmlspecialchars($row['apptime']);
                      $disease = htmlspecialchars($row['disease']);
                      $allergy = htmlspecialchars($row['allergy']);
                      $pres = htmlspecialchars($row['prescription']);

                      
                      echo "<tr>
                        <td>$doctor</td>
                        <td>$pid</td>
                        <td>$ID</td>
                        <td>$fname</td>
                        <td>$lname</td>
                        <td>$appdate</td>
                        <td>$apptime</td>
                        <td>$disease</td>
                        <td>$allergy</td>
                        <td>$pres</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
        <br>
      </div>
      </div>
      </div>




      <div class="tab-pane fade" id="list-app" role="tabpanel" aria-labelledby="list-pat-list">

         <div class="col-md-8">
      <form class="form-group" action="appsearch.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="row">
        <div class="col-md-10"><input type="text" name="app_contact" placeholder="Entrez le contact" class = "form-control"></div>
        <div class="col-md-2"><input type="submit" name="app_search_submit" class="btn btn-primary" value="Rechercher"></div></div>
      </form>
    </div>
        
              <table class="table table-hover">
                <thead>
                  <tr>
                  <th scope="col">ID RDV</th>
                  <th scope="col">ID Patient</th>
                    <th scope="col">Pr&eacute;nom</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Genre</th>
                    <th scope="col">Email</th>
                    <th scope="col">Contact</th>
                    <th scope="col">M&eacute;decin</th>
                    <th scope="col">Honoraires</th>
                    <th scope="col">Date du RDV</th>
                    <th scope="col">Heure du RDV</th>
                    <th scope="col">Statut</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 

                    global $con;

                    $stmt = mysqli_prepare($con, "select * from appointmenttb");
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['ID']);?></td>
                        <td><?php echo htmlspecialchars($row['pid']);?></td>
                        <td><?php echo htmlspecialchars($row['fname']);?></td>
                        <td><?php echo htmlspecialchars($row['lname']);?></td>
                        <td><?php echo htmlspecialchars($row['gender']);?></td>
                        <td><?php echo htmlspecialchars($row['email']);?></td>
                        <td><?php echo htmlspecialchars($row['contact']);?></td>
                        <td><?php echo htmlspecialchars($row['doctor']);?></td>
                        <td><?php echo number_format($row['docFees'], 0, ',', ' ');?> GNF</td>
                        <td><?php echo htmlspecialchars($row['appdate']);?></td>
                        <td><?php echo htmlspecialchars($row['apptime']);?></td>
                        <td>
                    <?php if(($row['userStatus']==1) && ($row['doctorStatus']==1))  
                    {
                      echo "Actif";
                    }
                    if(($row['userStatus']==0) && ($row['doctorStatus']==1))  
                    {
                      echo "Annul&eacute; par le patient";
                    }

                    if(($row['userStatus']==1) && ($row['doctorStatus']==0))  
                    {
                      echo "Annul&eacute; par le m&eacute;decin";
                    }
                        ?></td>
                      </tr>
                    <?php } 
                    mysqli_stmt_close($stmt);
                    ?>
                </tbody>
              </table>
        <br>
      </div>

<div class="tab-pane fade" id="list-messages" role="tabpanel" aria-labelledby="list-messages-list">...</div>

      <div class="tab-pane fade" id="list-settings" role="tabpanel" aria-labelledby="list-settings-list">
        <form class="form-group" method="post" action="admin-panel1.php">
          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
          <div class="row">
                  <div class="col-md-4"><label>Nom du m&eacute;decin:</label></div>
                  <div class="col-md-8"><input type="text" class="form-control" name="doctor" onkeydown="return alphaOnly(event);" required></div><br><br>
                  <div class="col-md-4"><label>Sp&eacute;cialit&eacute;:</label></div>
                  <div class="col-md-8">
                   <select name="special" class="form-control" id="special" required="required">
                      <option value="head" name="spec" disabled selected>S&eacute;lectionner une sp&eacute;cialit&eacute;</option>
                      <option value="Médecine Générale" name="spec">M&eacute;decine G&eacute;n&eacute;rale</option>
                      <option value="Pédiatrie" name="spec">P&eacute;diatrie</option>
                      <option value="Maternité / Gynécologie" name="spec">Maternit&eacute; / Gyn&eacute;cologie</option>
                      <option value="Cardiologie" name="spec">Cardiologie</option>
                      <option value="Paludologie" name="spec">Paludologie</option>
                    </select>
                    </div><br><br>
                  <div class="col-md-4"><label>Email:</label></div>
                  <div class="col-md-8"><input type="email"  class="form-control" name="demail" required></div><br><br>
                  <div class="col-md-4"><label>Mot de passe:</label></div>
                  <div class="col-md-8"><input type="password" class="form-control"  onkeyup='check();' name="dpassword" id="dpassword"  required></div><br><br>
                  <div class="col-md-4"><label>Confirmer le mot de passe:</label></div>
                  <div class="col-md-8"  id='cpass'><input type="password" class="form-control" onkeyup='check();' name="cdpassword" id="cdpassword" required>&nbsp &nbsp<span id='message'></span> </div><br><br>
                 
                  <div class="col-md-4"><label>Honoraires:</label></div>
                  <div class="col-md-8"><input type="text" class="form-control"  name="docFees" required></div><br><br>
                </div>
          <input type="submit" name="docsub" value="Ajouter un m&eacute;decin" class="btn btn-primary">
        </form>
      </div>

      <div class="tab-pane fade" id="list-settings1" role="tabpanel" aria-labelledby="list-settings1-list">
        <form class="form-group" method="post" action="admin-panel1.php">
          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
          <div class="row">
          
                  <div class="col-md-4"><label>Email:</label></div>
                  <div class="col-md-8"><input type="email"  class="form-control" name="demail" required></div><br><br>
                  
                </div>
          <input type="submit" name="docsub1" value="Supprimer un m&eacute;decin" class="btn btn-primary" onclick="return confirm('Voulez-vous vraiment supprimer ?')">
        </form>
      </div>


       <div class="tab-pane fade" id="list-attend" role="tabpanel" aria-labelledby="list-attend-list">...</div>

       <div class="tab-pane fade" id="list-mes" role="tabpanel" aria-labelledby="list-mes-list">

         <div class="col-md-8">
      <form class="form-group" action="messearch.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="row">
        <div class="col-md-10"><input type="text" name="mes_contact" placeholder="Entrez le contact" class = "form-control"></div>
        <div class="col-md-2"><input type="submit" name="mes_search_submit" class="btn btn-primary" value="Rechercher"></div></div>
      </form>
    </div>
        
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th scope="col">Utilisateur</th>
                    <th scope="col">Email</th>
                    <th scope="col">Contact</th>
                    <th scope="col">Message</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 

                    global $con;

                    $stmt = mysqli_prepare($con, "select * from contact");
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['name']);?></td>
                        <td><?php echo htmlspecialchars($row['email']);?></td>
                        <td><?php echo htmlspecialchars($row['contact']);?></td>
                        <td><?php echo htmlspecialchars($row['message']);?></td>
                      </tr>
                    <?php } 
                    mysqli_stmt_close($stmt);
                    ?>
                </tbody>
              </table>
        <br>
      </div>



    </div>
  </div>
</div>
   </div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.10.1/sweetalert2.all.min.js"></script>
  </body>
</html>
