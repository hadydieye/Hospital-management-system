<?php 
session_start();
include('include/checklogin.php');
include("include/config.php");
check_admin_auth();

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

$admin = $_SESSION['admin_name'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'IBM Plex Sans', sans-serif;
      background: #f4f7fc;
      padding-top: 70px;
    }
    .navbar { background: -webkit-linear-gradient(left, #3931af, #00c6ff); }
    .navbar-brand { font-weight: 700; }
    .welcome-bar {
      background: white; border-radius: 12px; padding: 18px 30px;
      margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;
    }
    .welcome-bar h4 { margin: 0; color: #342ac1; font-weight: 600; }
    .welcome-bar .badge-info {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff);
      padding: 6px 16px; border-radius: 20px; font-size: 0.85rem;
    }
    .sidebar-card {
      background: white; border-radius: 12px; padding: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .sidebar-card .list-group-item {
      border: none; border-radius: 8px !important; margin-bottom: 4px;
      color: #555; font-weight: 500; transition: all 0.2s;
    }
    .sidebar-card .list-group-item:hover { background: #f0f2ff; color: #342ac1; }
    .sidebar-card .list-group-item.active {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff); color: #fff;
    }
    .content-card {
      background: white; border-radius: 12px; padding: 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06); min-height: 500px;
    }
    .dash-card {
      background: white; border-radius: 12px; padding: 30px 20px; text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      transition: transform 0.3s, box-shadow 0.3s; height: 100%; cursor: pointer;
    }
    .dash-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
    .dash-card .icon-circle {
      width: 70px; height: 70px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 15px; font-size: 28px;
    }
    .dash-card .icon-circle.purple { background: #e8e6ff; color: #342ac1; }
    .dash-card .icon-circle.blue { background: #e3f2fd; color: #1976d2; }
    .dash-card .icon-circle.green { background: #e8f5e9; color: #2e7d32; }
    .dash-card .icon-circle.orange { background: #fff3e0; color: #e65100; }
    .dash-card h5 { font-weight: 600; color: #333; margin-bottom: 8px; }
    .dash-card p { color: #777; font-size: 0.9rem; margin: 0; }
    .table thead th { background: #f8f9ff; color: #342ac1; font-weight: 600; border-bottom: 2px solid #e0e0ff; white-space: nowrap; }
    .table td { vertical-align: middle; }
    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; display: inline-block; }
    .status-badge.active { background: #e8f5e9; color: #2e7d32; }
    .status-badge.cancelled { background: #fbe9e7; color: #c62828; }
    .status-badge.doctor-cancelled { background: #fff3e0; color: #e65100; }
    .search-row { display: flex; gap: 8px; margin-bottom: 20px; }
    .search-row .form-control { border-radius: 8px; }
    .search-row .btn { border-radius: 8px; }
    @media (max-width: 768px) { .sidebar-card { margin-bottom: 20px; } }
  </style>
  <script>
    var check = function() {
      if (document.getElementById('dpassword').value == document.getElementById('cdpassword').value) {
        document.getElementById('message').style.color = '#5dd05d';
        document.getElementById('message').innerHTML = 'Correspond';
      } else {
        document.getElementById('message').style.color = '#f55252';
        document.getElementById('message').innerHTML = 'Ne correspond pas';
      }
    };
    function alphaOnly(event) {
      var key = event.keyCode;
      return ((key >= 65 && key <= 90) || key == 8 || key == 32);
    };
    function clickDiv(id) { document.querySelector(id).click(); }
  </script>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="fa fa-user-plus"></i> Smart Hospital</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="logout1.php"><i class="fa fa-sign-out"></i> D&eacute;connexion</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="welcome-bar">
      <h4><i class="fa fa-user-md" style="color:#342ac1;"></i> Bienvenue, <?php echo htmlspecialchars($admin) ?></h4>
      <span class="badge badge-info"><i class="fa fa-hospital-o"></i> R&eacute;ceptionniste</span>
    </div>

    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="sidebar-card">
          <div class="list-group" id="list-tab" role="tablist">
            <a class="list-group-item list-group-item-action active" id="list-dash-list" data-toggle="list" href="#list-dash" role="tab"><i class="fa fa-dashboard"></i> Tableau de bord</a>
            <a class="list-group-item list-group-item-action" href="#list-doc" id="list-doc-list" role="tab" data-toggle="list"><i class="fa fa-stethoscope"></i> M&eacute;decins</a>
            <a class="list-group-item list-group-item-action" href="#list-pat" id="list-pat-list" role="tab" data-toggle="list"><i class="fa fa-users"></i> Patients</a>
            <a class="list-group-item list-group-item-action" href="#list-app" id="list-app-list" role="tab" data-toggle="list"><i class="fa fa-calendar"></i> Rendez-vous</a>
            <a class="list-group-item list-group-item-action" href="#list-pres" id="list-pres-list" role="tab" data-toggle="list"><i class="fa fa-file-text"></i> Ordonnances</a>
            <a class="list-group-item list-group-item-action" href="#list-settings" id="list-adoc-list" role="tab" data-toggle="list"><i class="fa fa-plus-circle"></i> Ajouter m&eacute;decin</a>
            <a class="list-group-item list-group-item-action" href="#list-settings1" id="list-ddoc-list" role="tab" data-toggle="list"><i class="fa fa-trash"></i> Supprimer m&eacute;decin</a>
            <a class="list-group-item list-group-item-action" href="#list-mes" id="list-mes-list" role="tab" data-toggle="list"><i class="fa fa-envelope"></i> Messages</a>
          </div>
        </div>
      </div>

      <div class="col-md-9 mb-4">
        <div class="content-card">
          <div class="tab-content" id="nav-tabContent">

            <!-- DASHBOARD -->
            <div class="tab-pane fade show active" id="list-dash" role="tabpanel">
              <div class="row">
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-doc-list')">
                    <div class="icon-circle purple"><i class="fa fa-stethoscope"></i></div>
                    <h5>M&eacute;decins</h5>
                    <p>Voir la liste des m&eacute;decins</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-pat-list')">
                    <div class="icon-circle blue"><i class="fa fa-users"></i></div>
                    <h5>Patients</h5>
                    <p>Consulter les patients</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-app-list')">
                    <div class="icon-circle green"><i class="fa fa-calendar"></i></div>
                    <h5>Rendez-vous</h5>
                    <p>G&eacute;rer les consultations</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-pres-list')">
                    <div class="icon-circle orange"><i class="fa fa-file-text"></i></div>
                    <h5>Ordonnances</h5>
                    <p>Voir les prescriptions</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-adoc-list')">
                    <div class="icon-circle purple"><i class="fa fa-plus-circle"></i></div>
                    <h5>Ajouter</h5>
                    <p>Nouveau m&eacute;decin</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="clickDiv('#list-mes-list')">
                    <div class="icon-circle blue"><i class="fa fa-envelope"></i></div>
                    <h5>Messages</h5>
                    <p>Bo&icirc;te de r&eacute;ception</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- MEDECINS -->
            <div class="tab-pane fade" id="list-doc" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-stethoscope"></i> Liste des m&eacute;decins</h4>
              <div class="search-row">
                <form class="form-inline" action="doctorsearch.php" method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                  <input type="text" name="doctor_contact" placeholder="Rechercher par email" class="form-control mr-2">
                  <button type="submit" name="doctor_search_submit" class="btn btn-primary"><i class="fa fa-search"></i> Rechercher</button>
                </form>
              </div>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr><th>M&eacute;decin</th><th>Sp&eacute;cialit&eacute;</th><th>Email</th><th>Honoraires</th></tr>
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
                        <td><strong>$username</strong></td>
                        <td>$spec</td>
                        <td>$email</td>
                        <td>" . number_format($docFees, 0, ',', ' ') . " GNF</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
              </div>
            </div>

            <!-- PATIENTS -->
            <div class="tab-pane fade" id="list-pat" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-users"></i> Liste des patients</h4>
              <div class="search-row">
                <form class="form-inline" action="patientsearch.php" method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                  <input type="text" name="patient_contact" placeholder="Rechercher par contact" class="form-control mr-2">
                  <button type="submit" name="patient_search_submit" class="btn btn-primary"><i class="fa fa-search"></i> Rechercher</button>
                </form>
              </div>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr><th>ID</th><th>Pr&eacute;nom</th><th>Nom</th><th>Genre</th><th>Email</th><th>Contact</th></tr>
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
                        <td>$pid</td><td>$fname</td><td>$lname</td><td>$gender</td><td>$email</td><td>$contact</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
              </div>
            </div>

            <!-- RENDEZ-VOUS -->
            <div class="tab-pane fade" id="list-app" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-calendar"></i> D&eacute;tails des rendez-vous</h4>
              <div class="search-row">
                <form class="form-inline" action="appsearch.php" method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                  <input type="text" name="app_contact" placeholder="Rechercher par contact" class="form-control mr-2">
                  <button type="submit" name="app_search_submit" class="btn btn-primary"><i class="fa fa-search"></i> Rechercher</button>
                </form>
              </div>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr><th>ID RDV</th><th>ID Patient</th><th>Patient</th><th>Contact</th><th>M&eacute;decin</th><th>Honoraires</th><th>Date</th><th>Heure</th><th>Statut</th></tr>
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
                      <td><?php echo htmlspecialchars($row['fname']).' '.htmlspecialchars($row['lname']);?></td>
                      <td><?php echo htmlspecialchars($row['contact']);?></td>
                      <td><?php echo htmlspecialchars($row['doctor']);?></td>
                      <td><?php echo number_format($row['docFees'], 0, ',', ' ');?> GNF</td>
                      <td><?php echo htmlspecialchars($row['appdate']);?></td>
                      <td><?php echo htmlspecialchars($row['apptime']);?></td>
                      <td>
                        <?php
                          if($row['userStatus']==1 && $row['doctorStatus']==1) echo '<span class="status-badge active">Actif</span>';
                          elseif($row['userStatus']==0 && $row['doctorStatus']==1) echo '<span class="status-badge cancelled">Annul&eacute; patient</span>';
                          elseif($row['userStatus']==1 && $row['doctorStatus']==0) echo '<span class="status-badge doctor-cancelled">Annul&eacute; m&eacute;decin</span>';
                        ?>
                      </td>
                    </tr>
                  <?php }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
              </div>
            </div>

            <!-- ORDONNANCES -->
            <div class="tab-pane fade" id="list-pres" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-file-text"></i> Liste des ordonnances</h4>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr><th>M&eacute;decin</th><th>Patient</th><th>ID RDV</th><th>Date</th><th>Heure</th><th>Maladie</th><th>Allergie</th><th>Prescription</th></tr>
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
                        <td>$fname $lname (ID: $pid)</td>
                        <td>$ID</td>
                        <td>$appdate</td>
                        <td>$apptime</td>
                        <td>$disease</td>
                        <td>$allergy</td>
                        <td style=\"max-width:250px;\">$pres</td>
                      </tr>";
                    }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
              </div>
            </div>

            <!-- AJOUTER MEDECIN -->
            <div class="tab-pane fade" id="list-settings" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-plus-circle"></i> Ajouter un m&eacute;decin</h4>
              <form method="post" action="admin-panel.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Nom du m&eacute;decin</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="doctor" onkeydown="return alphaOnly(event);" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Sp&eacute;cialit&eacute;</label>
                  <div class="col-sm-9">
                    <select name="special" class="form-control" required>
                      <option value="" disabled selected>S&eacute;lectionner</option>
                      <option value="Médecine Générale">M&eacute;decine G&eacute;n&eacute;rale</option>
                      <option value="Pédiatrie">P&eacute;diatrie</option>
                      <option value="Maternité / Gynécologie">Maternit&eacute; / Gyn&eacute;cologie</option>
                      <option value="Cardiologie">Cardiologie</option>
                      <option value="Paludologie">Paludologie</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Email</label>
                  <div class="col-sm-9">
                    <input type="email" class="form-control" name="demail" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Mot de passe</label>
                  <div class="col-sm-9">
                    <input type="password" class="form-control" onkeyup='check();' name="dpassword" id="dpassword" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Confirmer</label>
                  <div class="col-sm-9">
                    <input type="password" class="form-control" onkeyup='check();' name="cdpassword" id="cdpassword" required>
                    <small id='message' class="form-text"></small>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Honoraires (GNF)</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" name="docFees" required>
                  </div>
                </div>
                <div class="form-group row mb-0">
                  <div class="col-sm-9 offset-sm-3">
                    <button type="submit" name="docsub" class="btn btn-primary px-5"><i class="fa fa-check"></i> Ajouter</button>
                  </div>
                </div>
              </form>
            </div>

            <!-- SUPPRIMER MEDECIN -->
            <div class="tab-pane fade" id="list-settings1" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-trash"></i> Supprimer un m&eacute;decin</h4>
              <form method="post" action="admin-panel.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Email du m&eacute;decin</label>
                  <div class="col-sm-9">
                    <input type="email" class="form-control" name="demail" required>
                  </div>
                </div>
                <div class="form-group row mb-0">
                  <div class="col-sm-9 offset-sm-3">
                    <button type="submit" name="docsub1" class="btn btn-danger px-5" onclick="return confirm('Voulez-vous vraiment supprimer ce m&eacute;decin ?')">
                      <i class="fa fa-trash"></i> Supprimer
                    </button>
                  </div>
                </div>
              </form>
            </div>

            <!-- MESSAGES -->
            <div class="tab-pane fade" id="list-mes" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-envelope"></i> Messages re&ccedil;us</h4>
              <div class="search-row">
                <form class="form-inline" action="messearch.php" method="post">
                  <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                  <input type="text" name="mes_contact" placeholder="Rechercher par contact" class="form-control mr-2">
                  <button type="submit" name="mes_search_submit" class="btn btn-primary"><i class="fa fa-search"></i> Rechercher</button>
                </form>
              </div>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr><th>Nom</th><th>Email</th><th>Contact</th><th>Message</th></tr>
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
                      <td style="max-width:300px;"><?php echo htmlspecialchars($row['message']);?></td>
                    </tr>
                  <?php }
                    mysqli_stmt_close($stmt);
                  ?>
                </tbody>
              </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
