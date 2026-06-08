<?php 
date_default_timezone_set('Africa/Conakry');
include('include/config.php');
include('include/checklogin.php');
check_patient_auth();
include('newfunc.php');

$pid = $_SESSION['pid'];
$username = $_SESSION['patient_name'];
$email = $_SESSION['email'];
$fname = $_SESSION['fname'];
$gender = $_SESSION['gender'];
$lname = $_SESSION['lname'];
$contact = $_SESSION['contact'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

if(isset($_POST['app-submit']))
{
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $pid = $_SESSION['pid'];
  $username = $_SESSION['patient_name'];
  $email = $_SESSION['email'];
  $fname = $_SESSION['fname'];
  $lname = $_SESSION['lname'];
  $gender = $_SESSION['gender'];
  $contact = $_SESSION['contact'];
  $doctor=$_POST['doctor'];
  $email=$_SESSION['email'];
  $docFees=$_POST['docFees'];

  $appdate=$_POST['appdate'];
  $apptime=$_POST['apptime'];
  $cur_date = date("Y-m-d");
  $cur_time = date("H:i:s");
  $apptime1 = strtotime($apptime);
  $appdate1 = strtotime($appdate);
	
  if(date("Y-m-d",$appdate1)>=$cur_date){
    if((date("Y-m-d",$appdate1)==$cur_date and date("H:i:s",$apptime1)>$cur_time) or date("Y-m-d",$appdate1)>$cur_date) {
      $stmt = mysqli_prepare($con, "select apptime from appointmenttb where doctor=? and appdate=? and apptime=?");
      mysqli_stmt_bind_param($stmt, "sss", $doctor, $appdate, $apptime);
      mysqli_stmt_execute($stmt);
      $check_result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($check_result)==0){
          mysqli_stmt_close($stmt);
          $stmt = mysqli_prepare($con, "insert into appointmenttb(pid,fname,lname,gender,email,contact,doctor,docFees,appdate,apptime,userStatus,doctorStatus) values(?,?,?,?,?,?,?,?,?,?,1,1)");
          mysqli_stmt_bind_param($stmt, "isssssssss", $pid, $fname, $lname, $gender, $email, $contact, $doctor, $docFees, $appdate, $apptime);
          mysqli_stmt_execute($stmt);
          $query = mysqli_stmt_affected_rows($stmt) > 0;
          mysqli_stmt_close($stmt);

          if($query)
          {
            echo "<script>alert('Rendez-vous pris avec succ&egrave;s');</script>";
          }
          else{
            echo "<script>alert('Impossible de traiter votre demande');</script>";
          }
      }
      else{
        mysqli_stmt_close($stmt);
        echo "<script>alert('Le m&eacute;decin n\'est pas disponible');</script>";
      }
    }
    else{
      echo "<script>alert('S&eacute;lectionnez une date ou une heure future!');</script>";
    }
  }
  else{
      echo "<script>alert('S&eacute;lectionnez une date ou une heure future!');</script>";
  }
  
}

if(isset($_GET['cancel']))
{
  if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $stmt = mysqli_prepare($con, "update appointmenttb set userStatus='0' where ID = ?");
  mysqli_stmt_bind_param($stmt, "i", $_GET['ID']);
  mysqli_stmt_execute($stmt);
  $query = mysqli_stmt_affected_rows($stmt) > 0;
  mysqli_stmt_close($stmt);
  if($query)
  {
    echo "<script>alert('Votre rendez-vous a &eacute;t&eacute; annul&eacute;');</script>";
  }
}

function generate_bill(){
  global $con;
  $pid = $_SESSION['pid'];
  $output='';
  $stmt = mysqli_prepare($con, "select p.pid,p.ID,p.fname,p.lname,p.doctor,p.appdate,p.apptime,p.disease,p.allergy,p.prescription,a.docFees from prestb p inner join appointmenttb a on p.ID=a.ID and p.pid = ? and p.ID = ?");
  mysqli_stmt_bind_param($stmt, "ii", $pid, $_GET['ID']);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  while($row = mysqli_fetch_array($result)){
    $output .= '
    <label> ID Patient : </label>'.$row["pid"].'<br/><br/>
    <label> ID Rendez-vous : </label>'.$row["ID"].'<br/><br/>
    <label> Nom du patient : </label>'.$row["fname"].' '.$row["lname"].'<br/><br/>
    <label> Nom du m&eacute;decin : </label>'.$row["doctor"].'<br/><br/>
    <label> Date du RDV : </label>'.$row["appdate"].'<br/><br/>
    <label> Heure du RDV : </label>'.$row["apptime"].'<br/><br/>
    <label> Maladie : </label>'.$row["disease"].'<br/><br/>
    <label> Allergies : </label>'.$row["allergy"].'<br/><br/>
    <label> Prescription : </label>'.$row["prescription"].'<br/><br/>
    <label> Montant pay&eacute; : </label>'.number_format($row["docFees"], 0, ',', ' ').' GNF<br/>
    ';
  }
  mysqli_stmt_close($stmt);
  return $output;
}

if(isset($_GET["generate_bill"])){
  if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  require_once("TCPDF/tcpdf.php");
  $obj_pdf = new TCPDF('P',PDF_UNIT,PDF_PAGE_FORMAT,true,'UTF-8',false);
  $obj_pdf -> SetCreator(PDF_CREATOR);
  $obj_pdf -> SetTitle("Generate Bill");
  $obj_pdf -> SetHeaderData('','',PDF_HEADER_TITLE,PDF_HEADER_STRING);
  $obj_pdf -> SetHeaderFont(Array(PDF_FONT_NAME_MAIN,'',PDF_FONT_SIZE_MAIN));
  $obj_pdf -> SetFooterFont(Array(PDF_FONT_NAME_MAIN,'',PDF_FONT_SIZE_MAIN));
  $obj_pdf -> SetDefaultMonospacedFont('helvetica');
  $obj_pdf -> SetFooterMargin(PDF_MARGIN_FOOTER);
  $obj_pdf -> SetMargins(PDF_MARGIN_LEFT,'5',PDF_MARGIN_RIGHT);
  $obj_pdf -> SetPrintHeader(false);
  $obj_pdf -> SetPrintFooter(false);
  $obj_pdf -> SetAutoPageBreak(TRUE, 10);
  $obj_pdf -> SetFont('helvetica','',12);
  $obj_pdf -> AddPage();

  $content = '';

  $content .= '
      <br/>
      <h2 align ="center"> Smart Hospital</h2></br>
      <h3 align ="center"> Facture</h3>
  ';
 
  $content .= generate_bill();
  $obj_pdf -> writeHTML($content);
  ob_end_clean();
  $obj_pdf -> Output("bill.pdf",'I');
}

function get_specs(){
  global $con;
  $stmt = mysqli_prepare($con, "select username,spec from doctb");
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $docarray = array();
    while($row =mysqli_fetch_assoc($result))
    {
        $docarray[] = $row;
    }
    mysqli_stmt_close($stmt);
    return json_encode($docarray);
}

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
    .navbar {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff);
    }
    .navbar-brand {
      font-weight: 700;
    }
    .welcome-bar {
      background: white;
      border-radius: 12px;
      padding: 18px 30px;
      margin-bottom: 25px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .welcome-bar h4 {
      margin: 0;
      color: #342ac1;
      font-weight: 600;
    }
    .welcome-bar .badge-info {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff);
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
    }
    .sidebar-card {
      background: white;
      border-radius: 12px;
      padding: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .sidebar-card .list-group-item {
      border: none;
      border-radius: 8px !important;
      margin-bottom: 4px;
      color: #555;
      font-weight: 500;
      transition: all 0.2s;
    }
    .sidebar-card .list-group-item:hover {
      background: #f0f2ff;
      color: #342ac1;
    }
    .sidebar-card .list-group-item.active {
      background: -webkit-linear-gradient(left, #3931af, #00c6ff);
      color: #fff;
    }
    .content-card {
      background: white;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      min-height: 500px;
    }
    .dash-card {
      background: white;
      border-radius: 12px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      transition: transform 0.3s, box-shadow 0.3s;
      height: 100%;
      cursor: pointer;
    }
    .dash-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    .dash-card .icon-circle {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      font-size: 28px;
    }
    .dash-card .icon-circle.purple {
      background: #e8e6ff;
      color: #342ac1;
    }
    .dash-card .icon-circle.blue {
      background: #e3f2fd;
      color: #1976d2;
    }
    .dash-card .icon-circle.green {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .dash-card h5 {
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }
    .dash-card p {
      color: #777;
      font-size: 0.9rem;
      margin: 0;
    }
    .form-section label {
      font-weight: 500;
      color: #444;
      margin-bottom: 4px;
    }
    .table thead th {
      background: #f8f9ff;
      color: #342ac1;
      font-weight: 600;
      border-bottom: 2px solid #e0e0ff;
    }
    .table td {
      vertical-align: middle;
    }
    .status-badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }
    .status-badge.active {
      background: #e8f5e9;
      color: #2e7d32;
    }
    .status-badge.cancelled {
      background: #fbe9e7;
      color: #c62828;
    }
    .status-badge.doctor-cancelled {
      background: #fff3e0;
      color: #e65100;
    }
    @media (max-width: 768px) {
      .sidebar-card {
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="fa fa-user-plus" aria-hidden="true"></i> Smart Hospital</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="logout.php"><i class="fa fa-sign-out"></i> D&eacute;connexion</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="welcome-bar">
      <h4><i class="fa fa-user" style="color:#342ac1;"></i> Bienvenue, <?php echo htmlspecialchars($username) ?></h4>
      <span class="badge badge-info"><i class="fa fa-envelope"></i> <?php echo htmlspecialchars($email) ?></span>
    </div>

    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="sidebar-card">
          <div class="list-group" id="list-tab" role="tablist">
            <a class="list-group-item list-group-item-action active" id="list-dash-list" data-toggle="list" href="#list-dash" role="tab"><i class="fa fa-dashboard"></i> Tableau de bord</a>
            <a class="list-group-item list-group-item-action" id="list-home-list" data-toggle="list" href="#list-home" role="tab"><i class="fa fa-plus-circle"></i> Prendre RDV</a>
            <a class="list-group-item list-group-item-action" href="#app-hist" id="list-pat-list" data-toggle="list" role="tab"><i class="fa fa-history"></i> Historique des RDV</a>
            <a class="list-group-item list-group-item-action" href="#list-pres" id="list-pres-list" data-toggle="list" role="tab"><i class="fa fa-file-text"></i> Ordonnances</a>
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
                  <div class="dash-card" onclick="document.getElementById('list-home-list').click()">
                    <div class="icon-circle purple"><i class="fa fa-plus-circle"></i></div>
                    <h5>Prendre un RDV</h5>
                    <p>Programmer une consultation</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="document.getElementById('list-pat-list').click()">
                    <div class="icon-circle blue"><i class="fa fa-calendar"></i></div>
                    <h5>Mes RDV</h5>
                    <p>Voir l'historique</p>
                  </div>
                </div>
                <div class="col-sm-4 mb-3">
                  <div class="dash-card" onclick="document.getElementById('list-pres-list').click()">
                    <div class="icon-circle green"><i class="fa fa-file-text"></i></div>
                    <h5>Ordonnances</h5>
                    <p>Voir mes prescriptions</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- PRENDRE RDV -->
            <div class="tab-pane fade" id="list-home" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-plus-circle"></i> Cr&eacute;er un rendez-vous</h4>
              <form class="form-section" method="post" action="patient-panel.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Sp&eacute;cialit&eacute;</label>
                  <div class="col-sm-9">
                    <select name="spec" class="form-control" id="spec">
                      <option value="" disabled selected>S&eacute;lectionner une sp&eacute;cialit&eacute;</option>
                      <?php display_specs(); ?>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">M&eacute;decin</label>
                  <div class="col-sm-9">
                    <select name="doctor" class="form-control" id="doctor" required>
                      <option value="" disabled selected>S&eacute;lectionner un m&eacute;decin</option>
                      <?php display_docs(); ?>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Honoraires</label>
                  <div class="col-sm-9">
                    <input class="form-control" type="text" name="docFees" id="docFees" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Date du RDV</label>
                  <div class="col-sm-9">
                    <input type="date" class="form-control" name="appdate">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Heure du RDV</label>
                  <div class="col-sm-9">
                    <select name="apptime" class="form-control" id="apptime" required>
                      <option value="" disabled selected>Choisir l'heure</option>
                      <option value="08:00:00">08:00</option>
                      <option value="10:00:00">10:00</option>
                      <option value="12:00:00">12:00</option>
                      <option value="14:00:00">14:00</option>
                      <option value="16:00:00">16:00</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row mb-0">
                  <div class="col-sm-9 offset-sm-3">
                    <button type="submit" name="app-submit" class="btn btn-primary px-5"><i class="fa fa-check"></i> Cr&eacute;er le rendez-vous</button>
                  </div>
                </div>
              </form>
            </div>

            <!-- HISTORIQUE RDV -->
            <div class="tab-pane fade" id="app-hist" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-history"></i> Historique des rendez-vous</h4>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>M&eacute;decin</th>
                    <th>Honoraires</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    global $con;
                    $stmt = mysqli_prepare($con, "select ID,doctor,docFees,appdate,apptime,userStatus,doctorStatus from appointmenttb where fname = ? and lname = ?");
                    mysqli_stmt_bind_param($stmt, "ss", $fname, $lname);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['doctor']);?></td>
                      <td><?php echo number_format($row['docFees'], 0, ',', ' ');?> GNF</td>
                      <td><?php echo htmlspecialchars($row['appdate']);?></td>
                      <td><?php echo htmlspecialchars($row['apptime']);?></td>
                      <td>
                        <?php
                          if($row['userStatus']==1 && $row['doctorStatus']==1) echo '<span class="status-badge active">Actif</span>';
                          elseif($row['userStatus']==0 && $row['doctorStatus']==1) echo '<span class="status-badge cancelled">Annul&eacute; par vous</span>';
                          elseif($row['userStatus']==1 && $row['doctorStatus']==0) echo '<span class="status-badge doctor-cancelled">Annul&eacute; par le m&eacute;decin</span>';
                        ?>
                      </td>
                      <td>
                        <?php if($row['userStatus']==1 && $row['doctorStatus']==1){ ?>
                          <a href="patient-panel.php?ID=<?php echo htmlspecialchars($row['ID'])?>&cancel=update&csrf_token=<?php echo $csrf_token; ?>"
                             onclick="return confirm('&Ecirc;tes-vous s&ucirc;r de vouloir annuler ?')"
                             class="btn btn-danger btn-sm">Annuler</a>
                        <?php } else { ?>
                          <span class="text-muted">Annul&eacute;</span>
                        <?php } ?>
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
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-file-text"></i> Mes ordonnances</h4>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>M&eacute;decin</th>
                    <th>ID RDV</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Maladies</th>
                    <th>Allergies</th>
                    <th>Prescription</th>
                    <th>Facture</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    global $con;
                    $stmt = mysqli_prepare($con, "select doctor,ID,appdate,apptime,disease,allergy,prescription from prestb where pid=?");
                    mysqli_stmt_bind_param($stmt, "i", $pid);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($row['doctor']);?></td>
                      <td><?php echo htmlspecialchars($row['ID']);?></td>
                      <td><?php echo htmlspecialchars($row['appdate']);?></td>
                      <td><?php echo htmlspecialchars($row['apptime']);?></td>
                      <td><?php echo htmlspecialchars($row['disease']);?></td>
                      <td><?php echo htmlspecialchars($row['allergy']);?></td>
                      <td><?php echo htmlspecialchars($row['prescription']);?></td>
                      <td>
                        <form method="get" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                          <input type="hidden" name="ID" value="<?php echo htmlspecialchars($row['ID'])?>">
                          <button type="submit" name="generate_bill" class="btn btn-success btn-sm"
                                  onclick="return confirm('Confirmer le paiement ?')">
                            <i class="fa fa-print"></i> Facture
                          </button>
                        </form>
                      </td>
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

  <script>
    // Filtre médecin par spécialité
    document.addEventListener('DOMContentLoaded', function() {
      var specEl = document.getElementById('spec');
      if (specEl) {
        specEl.onchange = function() {
          var spec = this.value;
          var docs = document.getElementById('doctor').options;
          for (var i = 0; i < docs.length; i++) {
            docs[i].style.display = '';
            if (docs[i].getAttribute('data-spec') != spec) {
              docs[i].style.display = 'none';
            }
          }
        };
      }
      var doctorEl = document.getElementById('doctor');
      if (doctorEl) {
        doctorEl.onchange = function() {
          var sel = this.options[this.selectedIndex];
          if (sel) {
            document.getElementById('docFees').value = sel.getAttribute('data-value') || '';
          }
        };
      }
    });
  </script>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
