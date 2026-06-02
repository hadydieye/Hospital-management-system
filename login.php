<?php include("include/config.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Connexion - Smart Hospital</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">

    <style>
        .form-control {
            border-radius: 0.75rem;
        }
        
        body {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            background-size: cover;
        }
        
        .login-container {
            margin-top: 100px;
            margin-bottom: 40px;
        }
        
        .card {
            background: #f8f9fa;
            border-top-left-radius: 5%;
            border-bottom-left-radius: 5%;
            border-top-right-radius: 5%;
            border-bottom-right-radius: 5%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .btnRegister {
            float: right;
            margin-top: 5%;
            border: none;
            border-radius: 1.5rem;
            padding: 8px 20px;
            background: #0062cc;
            color: #fff;
            font-weight: 600;
            width: auto;
            cursor: pointer;
        }
        
        .btnRegister:hover {
            background: #0052cc;
        }
        
        .nav-tabs {
            margin-top: 3%;
            border: none;
            background: #0062cc;
            border-radius: 1.5rem;
            width: 100%;
        }
        
        .nav-tabs .nav-link {
            padding: 8px 15px;
            height: 34px;
            font-weight: 600;
            color: #fff;
            border-top-right-radius: 1.5rem;
            border-bottom-right-radius: 1.5rem;
        }
        
        .nav-tabs .nav-link:hover {
            border: none;
            background: rgba(255,255,255,0.1);
        }
        
        .nav-tabs .nav-link.active {
            color: #0062cc;
            border: 2px solid #0062cc;
            border-top-left-radius: 1.5rem;
            border-bottom-left-radius: 1.5rem;
            background: #fff;
        }
        
        .register-heading {
            text-align: center;
            margin-top: 8%;
            margin-bottom: -15%;
            color: #495057;
            font-family: 'IBM Plex Sans', sans-serif;
        }
        
        .login-left {
            text-align: center;
            color: #fff;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        
        .login-left img {
            width: 60%;
            margin-bottom: 20px;
        }
        
        .login-left h3 {
            font-family: 'IBM Plex Sans', sans-serif;
            margin-bottom: 15px;
        }
        
        .login-left p {
            font-family: 'IBM Plex Sans', sans-serif;
            font-size: 1.1rem;
        }
        
        .forgot-link {
            display: block;
            margin-top: 10px;
            color: #0062cc;
            text-decoration: none;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .login-container {
                margin-top: 80px;
                padding: 15px;
            }
            
            .nav-tabs {
                width: 100%;
            }
        }
    </style>

    <script>
        var check = function() {
            if (document.getElementById('password').value ==
                document.getElementById('cpassword').value) {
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

        function checklen() {
            var pass1 = document.getElementById("password");
            if(pass1.value.length<6){
                alert("Le mot de passe doit contenir au moins 6 caractères.");
                return false;
            }
        }
    </script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand js-scroll-trigger" href="index.php" style="margin-top: 10px; margin-left: -65px; font-family: 'IBM Plex Sans', sans-serif;"><h4><i class="fa fa-user-plus" aria-hidden="true"></i>&nbsp; SMART HOSPITAL</h4></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item" style="margin-right: 40px;">
                        <a class="nav-link js-scroll-trigger" href="index.php" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>ACCUEIL</h6></a>
                    </li>
                    <li class="nav-item" style="margin-right: 40px;">
                        <a class="nav-link js-scroll-trigger" href="services.html" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>À PROPOS</h6></a>
                    </li>
                    <li class="nav-item" style="margin-right: 40px;">
                        <a class="nav-link js-scroll-trigger" href="contact.php" style="color: white; font-family: 'IBM Plex Sans', sans-serif;"><h6>CONTACT</h6></a>
                    </li>
                    <li class="nav-item dropdown" style="margin-right: 40px;">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: white; font-family: 'IBM Plex Sans', sans-serif;">
                            <h6>CONNEXION</h6>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="font-family: 'IBM Plex Sans', sans-serif;">
                            <a class="dropdown-item" href="#patient" data-toggle="tab">Connexion Patient</a>
                            <a class="dropdown-item" href="#doctor" data-toggle="tab">Connexion Médecin</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#admin" data-toggle="tab">Connexion Réceptionniste</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#register" data-toggle="tab">Inscription Patient</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container login-container">
        <div class="row">
            <div class="col-md-3 login-left" style="margin-top: 5%;">
                <img src="images/logo_white.svg" alt="Smart Hospital Logo" style="width: 80%; max-width: 250px;">
                <h3>Bienvenue</h3>
                <p>Connectez-vous pour accéder à votre espace.</p>
            </div>
            
            <div class="col-md-9" style="margin-top: 40px;">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="patient-tab" data-toggle="tab" href="#patient" role="tab" aria-controls="patient" aria-selected="true">Patient</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="doctor-tab" data-toggle="tab" href="#doctor" role="tab" aria-controls="doctor" aria-selected="false">Médecin</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="admin-tab" data-toggle="tab" href="#admin" role="tab" aria-controls="admin" aria-selected="false">Réceptionniste</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false">Inscription</a>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="myTabContent">
                            <!-- Patient Login Tab -->
                            <div class="tab-pane fade show active" id="patient" role="tabpanel" aria-labelledby="patient-tab">
                                <h3 class="register-heading">Connexion Patient</h3>
                                <form method="post" action="func.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <div class="row register-form" style="padding: 10%; margin-top: 5%;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="email" class="form-control" placeholder="Votre Email *" name="email" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Mot de passe *" name="password2" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <a href="#register" data-toggle="tab" class="forgot-link">Pas encore de compte ? Inscrivez-vous ici</a>
                                        </div>
                                        <div class="col-md-12" style="text-align: right; margin-top: 20px;">
                                            <input type="submit" class="btnRegister" name="patsub" value="Connexion">
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Doctor Login Tab -->
                            <div class="tab-pane fade show" id="doctor" role="tabpanel" aria-labelledby="doctor-tab">
                                <h3 class="register-heading">Connexion Médecin</h3>
                                <form method="post" action="func1.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <div class="row register-form" style="padding: 10%; margin-top: 5%;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" placeholder="Nom d'utilisateur *" name="username3" onkeydown="return alphaOnly(event);" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Mot de passe *" name="password3" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="text-align: right; margin-top: 20px;">
                                            <input type="submit" class="btnRegister" name="docsub1" value="Connexion">
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Admin Login Tab -->
                            <div class="tab-pane fade show" id="admin" role="tabpanel" aria-labelledby="admin-tab">
                                <h3 class="register-heading">Connexion Réceptionniste</h3>
                                <form method="post" action="func3.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <div class="row register-form" style="padding: 10%; margin-top: 5%;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" placeholder="Nom d'utilisateur *" name="username1" onkeydown="return alphaOnly(event);" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Mot de passe *" name="password2" required/>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="text-align: right; margin-top: 20px;">
                                            <input type="submit" class="btnRegister" name="adsub" value="Connexion">
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Patient Registration Tab -->
                            <div class="tab-pane fade show" id="register" role="tabpanel" aria-labelledby="register-tab">
                                <h3 class="register-heading">Inscription Patient</h3>
                                <form method="post" action="func2.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <div class="row register-form" style="padding: 10%; margin-top: 5%;">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" placeholder="Prénom *" name="fname" onkeydown="return alphaOnly(event);" required/>
                                            </div>
                                            <div class="form-group">
                                                <input type="email" class="form-control" placeholder="Votre Email *" name="email" required/>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="Mot de passe *" id="password" name="password" onkeyup='check();' required/>
                                            </div>
                                            <div class="form-group">
                                                <div class="maxl">
                                                    <label class="radio inline">
                                                        <input type="radio" name="gender" value="Masculin" checked>
                                                        <span> Homme </span>
                                                    </label>
                                                    <label class="radio inline">
                                                        <input type="radio" name="gender" value="F&eacute;minin">
                                                        <span>Femme </span>
                                                    </label>
                                                </div>
                                                <a href="#patient" data-toggle="tab">Déjà un compte ?</a>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" placeholder="Nom *" name="lname" onkeydown="return alphaOnly(event);" required/>
                                            </div>
                                            <div class="form-group">
                                                <input type="tel" minlength="13" maxlength="13" name="contact" class="form-control" placeholder="+224XXXXXXXXX" required/>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" class="form-control" id="cpassword" placeholder="Confirmer le mot de passe *" name="cpassword" onkeyup='check();' required/><span id='message'></span>
                                            </div>
                                            <input type="submit" class="btnRegister" name="patsub1" onclick="return checklen();" value="S'inscrire"/>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer style="background: -webkit-linear-gradient(left, #3931af, #00c6ff); color: white; text-align: center; padding: 20px; font-family: 'IBM Plex Sans', sans-serif;">
        <p>&copy; 2025 Smart Hospital - Hôpital de Conakry, Guinée. Tous droits réservés.</p>
        <p><i class="fa fa-phone"></i> +224 622 33 44 55 | <i class="fa fa-envelope"></i> contact@smarthospital.gn</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script>
        // Handle dropdown tab switching
        $(document).ready(function() {
            $('.dropdown-item').click(function(e) {
                e.preventDefault();
                var tabId = $(this).attr('href');
                $('a[href="' + tabId + '"]').tab('show');
            });
        });
    </script>
</body>
</html>
