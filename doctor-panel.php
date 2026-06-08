<?php 
session_start();
include('include/checklogin.php');
include('include/config.php');
check_doctor_auth();
$doctor = $_SESSION['dname'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

if(isset($_GET['cancel']))
{
  if (!isset($_GET['csrf_token']) || $_GET['csrf_token'] !== $_SESSION['csrf_token']) {
      die('Validation CSRF &eacute;chou&eacute;e');
  }
  $stmt = mysqli_prepare($con, "update appointmenttb set doctorStatus='0' where ID = ?");
  mysqli_stmt_bind_param($stmt, "i", $_GET['ID']);
  mysqli_stmt_execute($stmt);
  $query = mysqli_stmt_affected_rows($stmt) > 0;
  mysqli_stmt_close($stmt);
  if($query)
  {
    echo "<script>alert('Rendez-vous annul&eacute; avec succ&egrave;s');</script>";
  }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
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
    .table thead th {
      background: #f8f9ff;
      color: #342ac1;
      font-weight: 600;
      border-bottom: 2px solid #e0e0ff;
      white-space: nowrap;
    }
    .table td {
      vertical-align: middle;
    }
    .status-badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
      display: inline-block;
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
    .search-bar {
      display: flex;
      align-items: center;
    }
    .search-bar .form-control {
      border-radius: 20px 0 0 20px;
      border: none;
      min-width: 200px;
    }
    .search-bar .btn-search {
      border-radius: 0 20px 20px 0;
      background: rgba(255,255,255,0.2);
      color: white;
      border: none;
    }
    .search-bar .btn-search:hover {
      background: rgba(255,255,255,0.3);
    }
    @media (max-width: 768px) {
      .sidebar-card { margin-bottom: 20px; }
      .search-bar .form-control { min-width: 120px; }
    }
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
            <form class="form-inline search-bar" method="post" action="search.php">
              <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
              <input class="form-control" type="text" placeholder="Contact patient" name="contact">
              <button type="submit" class="btn btn-search" name="search_submit"><i class="fa fa-search"></i></button>
            </form>
          </li>
          <li class="nav-item ml-3">
            <a class="nav-link" href="logout1.php"><i class="fa fa-sign-out"></i> D&eacute;connexion</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="welcome-bar">
      <h4><i class="fa fa-user-md" style="color:#342ac1;"></i> Dr. <?php echo htmlspecialchars($doctor) ?></h4>
      <span class="badge badge-info"><i class="fa fa-stethoscope"></i> M&eacute;decin traitant</span>
    </div>

    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="sidebar-card">
          <div class="list-group" id="list-tab" role="tablist">
            <a class="list-group-item list-group-item-action active" href="#list-dash" role="tab" data-toggle="list"><i class="fa fa-dashboard"></i> Tableau de bord</a>
            <a class="list-group-item list-group-item-action" href="#list-app" id="list-app-list" role="tab" data-toggle="list"><i class="fa fa-calendar"></i> Rendez-vous</a>
            <a class="list-group-item list-group-item-action" href="#list-pres" id="list-pres-list" role="tab" data-toggle="list"><i class="fa fa-file-text"></i> Ordonnances</a>
          </div>
        </div>
      </div>

      <div class="col-md-9 mb-4">
        <div class="content-card">
          <div class="tab-content" id="nav-tabContent">

            <!-- DASHBOARD -->
            <div class="tab-pane fade show active" id="list-dash" role="tabpanel">
              <div class="row">
                <div class="col-sm-6 mb-3">
                  <div class="dash-card" onclick="document.getElementById('list-app-list').click()">
                    <div class="icon-circle blue"><i class="fa fa-calendar"></i></div>
                    <h5>Mes rendez-vous</h5>
                    <p>Voir et g&eacute;rer les consultations</p>
                  </div>
                </div>
                <div class="col-sm-6 mb-3">
                  <div class="dash-card" onclick="document.getElementById('list-pres-list').click()">
                    <div class="icon-circle green"><i class="fa fa-file-text"></i></div>
                    <h5>Ordonnances</h5>
                    <p>Consulter les prescriptions</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- RDV -->
            <div class="tab-pane fade" id="list-app" role="tabpanel">
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-calendar"></i> Rendez-vous re&ccedil;us</h4>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Patient</th>
                    <th>Contact</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                    <th>Action</th>
                    <th>Prescrire</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    global $con;
                    $dname = $_SESSION['dname'];
                    $stmt = mysqli_prepare($con, "select pid,ID,fname,lname,gender,email,contact,appdate,apptime,userStatus,doctorStatus from appointmenttb where doctor=?");
                    mysqli_stmt_bind_param($stmt, "s", $dname);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                    <tr>
                      <td><strong><?php echo htmlspecialchars($row['fname']).' '.htmlspecialchars($row['lname']); ?></strong><br><small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small></td>
                      <td><?php echo htmlspecialchars($row['contact']); ?></td>
                      <td><?php echo htmlspecialchars($row['appdate']); ?></td>
                      <td><?php echo htmlspecialchars($row['apptime']); ?></td>
                      <td>
                        <?php
                          if($row['userStatus']==1 && $row['doctorStatus']==1) echo '<span class="status-badge active">Actif</span>';
                          elseif($row['userStatus']==0 && $row['doctorStatus']==1) echo '<span class="status-badge cancelled">Annul&eacute; patient</span>';
                          elseif($row['userStatus']==1 && $row['doctorStatus']==0) echo '<span class="status-badge doctor-cancelled">Annul&eacute; par vous</span>';
                        ?>
                      </td>
                      <td>
                        <?php if($row['userStatus']==1 && $row['doctorStatus']==1){ ?>
                          <a href="doctor-panel.php?ID=<?php echo htmlspecialchars($row['ID'])?>&cancel=update&csrf_token=<?php echo $csrf_token; ?>"
                             onclick="return confirm('&Ecirc;tes-vous s&ucirc;r de vouloir annuler ?')"
                             class="btn btn-outline-danger btn-sm">Annuler</a>
                        <?php } else { ?>
                          <span class="text-muted">—</span>
                        <?php } ?>
                      </td>
                      <td>
                        <?php if($row['userStatus']==1 && $row['doctorStatus']==1){ ?>
                          <a href="prescribe.php?pid=<?php echo htmlspecialchars($row['pid']) ?>&ID=<?php echo htmlspecialchars($row['ID']) ?>&fname=<?php echo htmlspecialchars($row['fname']) ?>&lname=<?php echo htmlspecialchars($row['lname']) ?>&appdate=<?php echo htmlspecialchars($row['appdate']) ?>&apptime=<?php echo htmlspecialchars($row['apptime']) ?>"
                             class="btn btn-success btn-sm"><i class="fa fa-plus-circle"></i> Prescrire</a>
                        <?php } else { ?>
                          <span class="text-muted">—</span>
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
              <h4 class="mb-4" style="color:#342ac1;"><i class="fa fa-file-text"></i> Prescriptions envoy&eacute;es</h4>
              <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Patient</th>
                    <th>ID RDV</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Maladie</th>
                    <th>Allergie</th>
                    <th>Prescription</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    global $con;
                    $stmt = mysqli_prepare($con, "select pid,fname,lname,ID,appdate,apptime,disease,allergy,prescription from prestb where doctor=?");
                    mysqli_stmt_bind_param($stmt, "s", $doctor);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_array($result)){
                  ?>
                    <tr>
                      <td><strong><?php echo htmlspecialchars($row['fname']).' '.htmlspecialchars($row['lname']); ?></strong><br><small class="text-muted">ID: <?php echo htmlspecialchars($row['pid']); ?></small></td>
                      <td><?php echo htmlspecialchars($row['ID']); ?></td>
                      <td><?php echo htmlspecialchars($row['appdate']); ?></td>
                      <td><?php echo htmlspecialchars($row['apptime']); ?></td>
                      <td><?php echo htmlspecialchars($row['disease']); ?></td>
                      <td><?php echo htmlspecialchars($row['allergy']); ?></td>
                      <td style="max-width:250px;"><?php echo htmlspecialchars($row['prescription']); ?></td>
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
