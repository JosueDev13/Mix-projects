<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Song Sleuth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" type="image/png" href="https://cdn.icon-icons.com/icons2/640/PNG/512/music-note-circle-shape-brand_icon-icons.com_59119.png">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/metisMenu.css">
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/typography.css">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/default-css.css">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/styles.css">
    <link rel="stylesheet" href="<?=base_url()?>/Plantilla/assets/css/responsive.css">
    <!-- modernizr css -->
    <script src="<?=base_url()?>/Plantilla/assets/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <div class="page-container">
        <div class="sidebar-menu">
            <div class="sidebar-header">
                <div class="logo">
                    <a href="<?=base_url('/')?>"><img src="https://cdn.icon-icons.com/icons2/640/PNG/512/music-note-circle-shape-brand_icon-icons.com_59119.png" alt="Song Sleuth"></a>
                </div>
            </div>
            <div class="main-menu">
                <div class="menu-inner">
                    <nav>
                        <ul class="metismenu" id="menu">
                            <li class="active">
                                <a href="<?=base_url('/Photo')?>" aria-expanded="true"><i class="menu-icon fa fa-camera"></i><span>Fotografías</span></a>
                            </li>
                            <li>
                                <a href="<?=base_url('/Artistas')?>" aria-expanded="true"><i class="menu-icon fa fa-users"></i><span>Artistas
                                    </span></a>
                            </li>          
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header-area">
                <div class="row align-items-center">
                    <div class="col-md-6 col-sm-8 clearfix">
                        <div class="nav-btn pull-left">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-4 clearfix">
                    </div>
                </div>
            </div>
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                            <h4 class="page-title pull-left">Song Sleuth</h4>
                            </ul>
                            <div class="col-md-6 col-sm-4 clearfix">
                    </div>
                        </div>
                    </div>
                    <div class="col-sm-6 clearfix">
                        <div class="user-profile pull-right">
                            <img class="avatar user-thumb" src="https://preview.redd.it/lhi6pkg6ma341.png?auto=webp&s=3904901fb6008439404cc5e5b0fc5372367978a7" alt="avatar">
                            <h4 class="user-name dropdown-toggle" data-toggle="dropdown">Josué Crespín<i class="fa fa-angle-down"></i></h4>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?=base_url('/Photo')?>">Fotografías</a>
                                <a class="dropdown-item" href="<?=base_url('/Artistas')?>">Artistas</a>
                                <a class="dropdown-item" href="#">Inicio sesión</a>
                                <a class="dropdown-item" href="#">Cerrar sesión</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
            <?=$this->renderSection('contenido')?>
        </div> 
                   
                    
                </div>
            </div>
        </div>
        <footer>
            <div class="footer-area">
                <p>© Hecho Por Josué Eduardo Crespín Sánchez</p>
            </div>
        </footer>
    </div>
    <script src="<?=base_url()?>/Plantilla/assets/js/vendor/jquery-2.2.4.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/popper.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/metisMenu.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/jquery.slimscroll.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/jquery.slicknav.min.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/plugins.js"></script>
    <script src="<?=base_url()?>/Plantilla/assets/js/scripts.js"></script>
</body>
</html>
