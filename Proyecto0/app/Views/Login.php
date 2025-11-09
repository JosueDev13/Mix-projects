<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="au theme template">
    <meta name="author" content="Hau Nguyen">
    <meta name="keywords" content="au theme template">


    <title>Login Bank Cheems</title>


    <link href="<?=base_url()?>/Archivo/assets/css/font-face.css" rel="stylesheet" media="all">
    <link rel="icon" type="IMG/logo.gif" href="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png">
    <link href="<?=base_url()?>/Archivo/vendors/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/Archivo/vendors/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/Archivo/vendors/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">


    <link href="<?=base_url()?>/Archivo/vendors/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <link href="<?=base_url()?>/plantilla/vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/plantilla/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">
    <link href="<?=base_url()?>/Archivo/assets/css/theme.css" rel="stylesheet" media="all">

</head>

<body class="animsition">
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
                            <a href="<?=base_url('HomePrincipal')?>">
                                <img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png" alt="Coin Cheems" width="200px">
                            </a>
                        </div>
                        <div class="login-form">
                            <form action="<?=base_url()?>/Login" method="post">
                                <div class="form-group">
                                    <label>USUARIO</label>
                                    <input class="au-input au-input--full" type="text" name="txtUsuario" placeholder="Usuario">
                                </div>
                                <div class="form-group">
                                    <label>CLAVE</label>
                                    <input class="au-input au-input--full" type="password" name="txtClave" placeholder="Clave">
                                </div>
                                <button class="au-btn au-btn--block au-btn--blue m-b-20" type="submit">Iniciar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Jquery JS-->
    <script src="<?=base_url()?>/Archivo/vendors/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="<?=base_url()?>/Archivo/vendors/bootstrap-4.1/popper.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/bootstrap-4.1/bootstrap.min.js"></script>
    <!-- Vendor JS       -->
    <script src="<?=base_url()?>/Archivo/vendors/slick/slick.min.js">
    </script>
    <script src="<?=base_url()?>/Archivo/vendors/vendor/wow/wow.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/animsition/animsition.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="<?=base_url()?>/Archivo/vendors/counter-up/jquery.waypoints.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/counter-up/jquery.counterup.min.js">
    </script>
    <script src="<?=base_url()?>/Archivo/vendors/circle-progress/circle-progress.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/chartjs/Chart.bundle.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/select2/select2.min.js">
    </script>

<script src="<?=base_url()?>/Archivo/js/main.js"></script>

</body>
</html>

