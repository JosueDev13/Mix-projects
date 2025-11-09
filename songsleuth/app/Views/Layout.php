<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.0.5/css/dataTables.dataTables.min.css">
    <script src="//cdn.datatables.net/2.0.5/js/dataTables.min.js"></script>
    <link rel="icon" type="IMG/logo.gif" href="https://s2.coinmarketcap.com/static/img/coins/64x64/10269.png">
        <!-- My Carpt-->
    <link href="<?=base_url()?>/Assets/Css/Style.css" rel="stylesheet" media="all">
    <title>ArtistAtlas</title>
</head>
<body>
<div class="container-fluid overflow-hidden">
    <div class="row vh-100 overflow-auto">
      <!--Menu-->
    <nav>
    <div class="navbar">
        <div class="container nav-container">
            <input class="checkbox" type="checkbox"/>
            <div class="hamburger-lines">
                <span class="line line1"></span>
                <span class="line line2"></span>
                <span class="line line3"></span>
            </div>
            <div class="logo">
                <h2>ArtistAtlas</h2>
            </div>
            <div class="menu-items">
                <li><a href="#">Home</a></li>
                <li><a href="<?=base_url('/Artists')?>">Artists</a></li>
                <li><a href="<?=base_url('/Artist')?>">Artists</a></li>
            </div>
        </div>
    </div>
</nav>
<div class="container">
<?=$this->renderSection('Content')?>
</div>
</body>
</html>
