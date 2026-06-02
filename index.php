<?php include("include/config.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Smart Hospital - Hôpital de Conakry</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <style>
        body {
            font-family: 'IBM Plex Sans', sans-serif;
        }
        .bg-gradient {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
        }
        .navbar {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
        }
        .hero {
            padding: 140px 0 80px;
            color: white;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 20px auto;
        }
        .hero .btn-cta {
            border-radius: 30px;
            padding: 12px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 20px;
            background: white;
            color: #3931af;
            border: none;
            transition: transform 0.3s;
        }
        .hero .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .section-title {
            font-weight: 700;
            margin-bottom: 50px;
            color: #3931af;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            margin: 15px auto 0;
            border-radius: 2px;
        }
        .service-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px 20px;
            margin-bottom: 30px;
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .service-card i {
            font-size: 2.8rem;
            color: #0062cc;
            margin-bottom: 15px;
        }
        .service-card h5 {
            font-weight: 600;
            color: #333;
        }
        .stat-box {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            color: white;
            border-radius: 15px;
            padding: 35px 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-box h3 {
            font-size: 2.2rem;
            font-weight: 700;
        }
        .stat-box p {
            font-size: 1rem;
            margin-bottom: 0;
        }
        .about-section {
            background: #f8f9fa;
        }
        footer {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
            color: white;
            text-align: center;
            padding: 30px 0;
        }
        .hero-img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand js-scroll-trigger" href="index.php" style="font-family: 'IBM Plex Sans', sans-serif;">
                <h5 class="mb-0"><i class="fa fa-user-plus" aria-hidden="true"></i>&nbsp; SMART HOSPITAL</h5>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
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

    <section class="hero" style="background: linear-gradient(rgba(57, 49, 175, 0.85), rgba(0, 198, 255, 0.85)), url('images/hsptl.jpg') center/cover no-repeat;">
        <div class="container">
            <h1>Bienvenue au Smart Hospital</h1>
            <p class="lead">Votre santé, notre priorité — Des soins modernes et accessibles à Conakry, Guinée.</p>
            <p>Notre équipe pluridisciplinaire de médecins et spécialistes est dédiée à votre bien-être 24h/24.</p>
            <a href="login.php" class="btn btn-cta"><i class="fa fa-sign-in"></i>&nbsp; Accéder à mon espace</a>
            <br><br>
            <p><i class="fa fa-phone"></i> Urgences : +224 622 33 44 55</p>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="container">
            <h2 class="text-center section-title">Nos Services</h2>
            <div class="row">
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-stethoscope"></i><h5>Médecine Générale</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-child"></i><h5>Pédiatrie</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-female"></i><h5>Maternité</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-heartbeat"></i><h5>Cardiologie</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-bug"></i><h5>Paludologie</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-plus-square"></i><h5>Chirurgie</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-ambulance"></i><h5>Urgences 24h/24</h5></div></div>
                <div class="col-md-3 col-sm-6"><div class="service-card"><i class="fa fa-flask"></i><h5>Laboratoire</h5></div></div>
            </div>
        </div>
    </section>

    <section class="container" style="padding: 40px 0 80px;">
        <div class="row">
            <div class="col-md-3 col-sm-6"><div class="stat-box"><h3>50+</h3><p>Médecins</p></div></div>
            <div class="col-md-3 col-sm-6"><div class="stat-box"><h3>10 000+</h3><p>Patients</p></div></div>
            <div class="col-md-3 col-sm-6"><div class="stat-box"><h3>5</h3><p>Spécialités</p></div></div>
            <div class="col-md-3 col-sm-6"><div class="stat-box"><h3>24h/24</h3><p>Service</p></div></div>
        </div>
    </section>

    <section class="about-section" style="padding: 80px 0;">
        <div class="container">
            <h2 class="text-center section-title">Notre Mission</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="images/medical.jpg" alt="Smart Hospital" class="img-fluid rounded shadow" style="border-radius: 15px;">
                </div>
                <div class="col-md-6">
                    <p style="font-size: 1.15rem; line-height: 1.8; color: #555;">
                        Offrir des soins de santé accessibles, abordables et de haute qualité à chaque patient,
                        dans le respect de la dignité humaine. Nous nous engageons à innover constamment pour
                        améliorer la santé et le bien-être de la communauté guinéenne.
                    </p>
                    <div class="mt-4">
                        <a href="login.php" class="btn btn-primary btn-lg px-5" style="border-radius: 30px; background: -webkit-linear-gradient(left, #3931af, #00c6ff); border: none;">
                            <i class="fa fa-user-md"></i>&nbsp; Prendre un rendez-vous
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
