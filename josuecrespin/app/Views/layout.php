<html class="no-js" lang="en">
<head>
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bank Cheems</title>
    <meta name="description" content="Bank Cheems">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="<?=base_url()?>/plantilla/vendors/jqvmap/dist/jqvmap.min.css">


    <link rel="stylesheet" href="<?=base_url()?>/plantilla/assets/css/style.css">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800" rel="stylesheet" type="text/css">


<body>
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <br>
                <a class="navbar-brand" href="./"><img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png" alt="Cheems Coin"></a>
                <a class="navbar-brand hidden" href="./"><img src="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png"" alt="Cheems Coin"></a>            
            </div>
            <br>
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="<?=base_url('/inicio')?>"> 
                        <i class="menu-icon fa fa-home"></i>Inicio</a>
                    </li>
                    <li class="active">
                        <a href="<?=base_url('/roles')?>">
                         <i class="menu-icon fa fa-group"></i>Roles</a>
                    </li>
                </ul>
            </div>
        </nav>
    </aside>
    <div id="right-panel" class="right-panel">

    <header id="header" class="header">
            <div class="header-menu">
                <div class="col-sm-7">
                    
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" src="https://preview.redd.it/iysnv0fpu9341.png?auto=webp&s=c68b73a93c76194899dc583965a299e89b7ba683" alt="User Avatar">
                        </a>
                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="#"><i class="fa fa-user"></i>  Mi perfil <br> <p><center><p><?=$_SESSION['usuario']['nombre']?></p></center>
                            <a class="nav-link" href="<?=base_url()?>"><i class="fa fa-sign-in"></i> Iniciar sesión</a>
                            <a class="nav-link" href="<?=base_url('logout')?>"><i class="fa fa-sign-in" ></i> Cerrar sesión</a>
                        </div>
 
                    </div>
                       
                </div>
            </div>
        </header>
        <div class="content mt-3">
            <?=$this->renderSection('contenido')?>
        </div> 

    <script src="<?=base_url()?>/plantilla/vendors/jquery/dist/jquery.min.js"></script>
    <script src="<?=base_url()?>/plantilla/vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?=base_url()?>/plantilla/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>/plantilla/assets/js/main.js"></script>


    <script src="<?=base_url()?>/plantilla/vendors/chart.js/dist/Chart.bundle.min.js"></script>
    <script src="<?=base_url()?>/plantilla/assets/js/dashboard.js"></script>
    <script src="<?=base_url()?>/plantilla/assets/js/widgets.js"></script>
    <script src="<?=base_url()?>/plantilla/vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="<?=base_url()?>/plantilla/vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="<?=base_url()?>/plantilla/vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="<?=base_url()?>/plantilla/js/main.js"></script>

</body>

</head>
</html>