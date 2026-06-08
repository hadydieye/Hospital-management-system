<!DOCTYPE html>
<?php
session_start();
session_regenerate_id(true);
include('include/config.php');
include('include/checklogin.php');
check_doctor_auth();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$doctor = $_SESSION['dname'];
$pid='';
$ID='';
$appdate='';
$apptime='';
$fname = '';
$lname= '';
if(isset($_GET['pid']) && isset($_GET['ID']) && ($_GET['appdate']) && isset($_GET['apptime']) && isset($_GET['fname']) && isset($_GET['lname'])) {
$pid = htmlspecialchars($_GET['pid']);
  $ID = htmlspecialchars($_GET['ID']);
  $fname = htmlspecialchars($_GET['fname']);
  $lname = htmlspecialchars($_GET['lname']);
  $appdate = htmlspecialchars($_GET['appdate']);
  $apptime = htmlspecialchars($_GET['apptime']);
}



if(isset($_POST['prescribe']) && isset($_POST['pid']) && isset($_POST['ID']) && isset($_POST['appdate']) && isset($_POST['apptime']) && isset($_POST['lname']) && isset($_POST['fname'])){
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $appdate = $_POST['appdate'];
  $apptime = $_POST['apptime'];
  $disease = $_POST['disease'];
  $allergy = $_POST['allergy'];
  $fname = $_POST['fname'];
  $lname = $_POST['lname'];
  $pid = $_POST['pid'];
  $ID = $_POST['ID'];
  $prescription = $_POST['prescription'];
  
  $stmt = mysqli_prepare($con, "insert into prestb(doctor,pid,ID,fname,lname,appdate,apptime,disease,allergy,prescription) values (?,?,?,?,?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "siisssssss", $doctor, $pid, $ID, $fname, $lname, $appdate, $apptime, $disease, $allergy, $prescription);
  mysqli_stmt_execute($stmt);
  $query = mysqli_stmt_affected_rows($stmt) > 0;
  mysqli_stmt_close($stmt);
    if($query)
    {
      echo "<script>alert('Prescription enregistr&eacute;e !');</script>";
    }
    else{
      echo "<script>alert('Impossible de traiter votre demande. R&eacute;essayez!');</script>";
    }
}

?>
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
    .content-card {
      background: white; border-radius: 12px; padding: 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .content-card h4 { color: #342ac1; font-weight: 600; }
    .btn-primary {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff);
      border: none;
      border-radius: 8px;
    }
    .btn-primary:hover { opacity: 0.9; }
    textarea { border-radius: 8px; border: 1px solid #ced4da; padding: 10px; width: 100%; }
    textarea:focus { border-color: #342ac1; outline: none; box-shadow: 0 0 0 0.2rem rgba(52,42,193,0.15); }
    label { font-weight: 500; color: #444; }
  </style>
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
            <a class="nav-link" href="doctor-panel.php"><i class="fa fa-arrow-left"></i> Retour</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout1.php"><i class="fa fa-sign-out"></i> D&eacute;connexion</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="content-card">
          <h4 class="mb-4"><i class="fa fa-plus-circle"></i> Prescription pour <span style="color:#333;"><?php echo htmlspecialchars($fname).' '.htmlspecialchars($lname); ?></span></h4>
          <p class="text-muted mb-4"><i class="fa fa-user-md"></i> Dr. <?php echo htmlspecialchars($doctor); ?></p>

          <form method="post" action="prescribe.php">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <input type="hidden" name="fname" value="<?php echo htmlspecialchars($fname); ?>" />
            <input type="hidden" name="lname" value="<?php echo htmlspecialchars($lname); ?>" />
            <input type="hidden" name="appdate" value="<?php echo htmlspecialchars($appdate); ?>" />
            <input type="hidden" name="apptime" value="<?php echo htmlspecialchars($apptime); ?>" />
            <input type="hidden" name="pid" value="<?php echo htmlspecialchars($pid); ?>" />
            <input type="hidden" name="ID" value="<?php echo htmlspecialchars($ID); ?>" />

            <div class="form-group">
              <label>Maladie</label>
              <textarea rows="4" name="disease" required></textarea>
            </div>
            <div class="form-group">
              <label>Allergies</label>
              <textarea rows="4" name="allergy" required></textarea>
            </div>
            <div class="form-group">
              <label>Prescription</label>
              <textarea rows="6" name="prescription" required></textarea>
            </div>
            <div class="text-right">
              <a href="doctor-panel.php" class="btn btn-secondary px-4 mr-2">Annuler</a>
              <button type="submit" name="prescribe" class="btn btn-primary px-5"><i class="fa fa-check"></i> Prescrire</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
