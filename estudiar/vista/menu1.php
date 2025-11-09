<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <style>
        .bg-dark-custom {
            background: linear-gradient(135deg, #1f1c2c, #928dab);
        }
        .nav-link.active {
            background-color: #6c757d !important;
            border-radius: 0.25rem;
        }
        .dropdown-menu-dark {
            background-color: #343a40;
            border: none;
        }
        .dropdown-item:hover {
            background-color: #495057;
        }
        .text-white-custom {
            color: #e1e1e1 !important;
        }
        .sticky-top-custom {
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
    </style>

    <!-- MENU PRINCIPAL-->
<div class="col-12 col-sm-3 col-xl-2 px-sm-2 px-0 bg-dark-custom d-flex sticky-top sticky-top-custom">
    <div class="d-flex flex-sm-column flex-row flex-grow-1 align-items-center align-items-sm-start px-3 pt-2 text-white">
        <a href="/" class="d-flex align-items-center pb-sm-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-5">ITCA-DAW</span>
        </a>
        <ul class="nav nav-pills flex-sm-column flex-row flex-nowrap flex-shrink-1 flex-sm-grow-0 flex-grow-1 mb-sm-auto mb-0 justify-content-center align-items-center align-items-sm-start" id="menu">
            <li class="nav-item">
                <a href="index.php" class="nav-link px-sm-0 px-2 text-white">
                    <i class="fs-5 bi-house"></i><span class="ms-1 d-none d-sm-inline">Home</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="vProductos.php" class="nav-link px-sm-0 px-2 text-white">
                    <i class="bi bi-award-fill"></i><span class="ms-1 d-none d-sm-inline">Productos</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="vCategoria.php" class="nav-link px-sm-0 px-2 text-white">
                    <i class="bi bi-bookmark-fill"></i><span class="ms-1 d-none d-sm-inline">Categorías</span>
                </a>
            </li>
            
            
        </ul>
        <div class="dropdown py-sm-4 mt-sm-auto ms-auto ms-sm-0 flex-shrink-1">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi-person-circle fs-5"></i>
                <span class="ms-1 d-none d-sm-inline">Usuario</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="#">Perfil</a></li>
                <li><a class="dropdown-item" href="#">Cerrar sesión</a></li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>