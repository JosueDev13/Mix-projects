<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bank Cheems</title>
    <meta name="description" content="Sufee Admin - HTML5 Bank Cheems">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="IMG/logo.gif" href="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png">
    <link rel="stylesheet" href="<?=base_url()?>/Archivo/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/Archivo/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/Archivo/assets/css/style.css">
    <script src="<?=base_url()?>/Archivo/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>/Archivo/assets/js/main.js"></script>
     <!-- Jquery JS-->
     <script src="<?=base_url()?>/Archivo/vendor/jquery-3.2.1.min.js"></script>
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
</head>

<body>
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <!--logos-->
                <a class="navbar-brand" href="<?=base_url('HomePrincipal')?>"><img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="<?=base_url('HomePrincipal')?>"><img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png" alt="Logo"></a>
            </div>
<!--Menú principal-->
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li>
                        <a href="<?=base_url('HomeOne')?>"> <i class="menu-icon fa fa-home"></i>Inicio</a>
                        <a href="<?=base_url('RolesOne')?>"> <i class="menu-icon fa fa-group"></i>Roles</a>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <!--Menú par2-->
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-user"></i>Usuario</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="<?=base_url('LoginOne')?>">Iniciar sesión</a></li>
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="<?=base_url('RegisterOne')?>">Registrarse</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>
    <div id="right-panel" class="right-panel">
        <!--Header-->
        <header id="header" class="header">
            <div class="header-menu">
                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                        <div class="form-inline">
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" src="https://preview.redd.it/iysnv0fpu9341.png?auto=webp&s=c68b73a93c76194899dc583965a299e89b7ba683" alt="User Avatar">
                        </a>
                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="#"><i class="fa fa-user"></i>   Mi perfil <br> <center><p><?=$_SESSION['usuario']['nombre']?></p></center>
                            <a class="nav-link" href="#"><i class="fa fa-cog"></i> Configuración</a>
                            <a class="nav-link" href="<?=base_url('Loginout')?>"><i class="fa fa-power-off" ></i> Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>     
        <div class="content mt-3">
        <?=$this->renderSection('vista')?>
    </div>
               
            
    <script src="<?=base_url()?>/Archivo/vendors/jquery/dist/jquery.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?=base_url()?>/Archivo/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>/Archivo/assets/js/main.js"></script>

    <script src="<?=base_url()?>/Archivo/vendors/js/main.js"></script>
</body>
</html>
