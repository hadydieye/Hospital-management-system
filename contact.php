<?php
include("include/config.php");

if(isset($_POST['btnSubmit']))
{
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Validation CSRF &eacute;chou&eacute;e');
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
        echo 'alert("Message envoy&eacute; avec succ&egrave;s !");';
        echo 'window.location.href = "contact.php";';
        echo '</script>';
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Contact - Smart Hospital</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="contact.css">
    <style>
        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background: #f0f2f5;
        }
        .navbar {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
        }
        .contact-wrapper {
            padding-top: 100px;
            padding-bottom: 60px;
        }
        .card-contact {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            border: none;
            border-radius: 30px;
            padding: 10px 40px;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        footer {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            color: white;
            text-align: center;
            padding: 30px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php" style="font-family: 'IBM Plex Sans', sans-serif;">
                <h5 class="mb-0"><i class="fa fa-user-plus"></i>&nbsp; SMART HOSPITAL</h5>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item" style="margin-right: 30px;">
                        <a class="nav-link" href="index.php" style="color: white;"><h6 class="mb-0">ACCUEIL</h6></a>
                    </li>
                    <li class="nav-item" style="margin-right: 30px;">
                        <a class="nav-link" href="services.html" style="color: white;"><h6 class="mb-0">À PROPOS</h6></a>
                    </li>
                    <li class="nav-item" style="margin-right: 30px;">
                        <a class="nav-link" href="contact.php" style="color: white;"><h6 class="mb-0">CONTACT</h6></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary font-weight-bold px-4" href="login.php" style="border-radius: 25px; color: #3931af !important;">
                            <h6 class="mb-0">CONNEXION</h6>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container contact-wrapper">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-contact">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4" style="color: #3931af; font-weight: 700;">Contactez-nous</h2>
                        <p class="text-center text-muted mb-5">Besoin d'aide ? Envoyez-nous un message.</p>

                        <form method="post" action="contact.php">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Nom complet</label>
                                    <input type="text" class="form-control" name="txtName" placeholder="Votre nom" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="txtEmail" placeholder="Votre email" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Téléphone</label>
                                <input type="tel" class="form-control" name="txtPhone" placeholder="+224XXXXXXXXX" minlength="13" maxlength="13">
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <textarea class="form-control" name="txtMsg" rows="5" placeholder="Votre message..." required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" name="btnSubmit" class="btn btn-primary btn-lg px-5">
                                    <i class="fa fa-send"></i>&nbsp; Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Smart Hospital - Hôpital de Conakry, Guinée. Tous droits réservés.</p>
            <p><i class="fa fa-phone"></i> +224 622 33 44 55 | <i class="fa fa-envelope"></i> contact@smarthospital.gn</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>
