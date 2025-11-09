<?php
$HEADERS=file_get_contents('headers.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <?=$HEADERS?>
</head>
<body>
<div class="container-fluid overflow-hidden">
    <div class="row vh-100 overflow-auto">
        <?php
        include_once 'Menu.php';
        ?>
        <div class="col d-flex flex-column h-sm-100">
            <main class="row overflow-auto">
                <div class="col pt-4">
                    <h3>WELCOME TO THE SYSTEM`S</h3>
                    <p class="lead">PRODUCTS</p>
                    <hr/>
                </div>
            </main>
            <div class="card">
                <img class="card-img-top" src="https://jumbo.vteximg.com.br/arquivos/ids/311066-750-750/Principal-5141.jpg?v=637025995567670000" alt="Coffee Juan Valdez">
                <div class="card-body">
                    <h5 class="card-title">Coffee Juan Valdez</h5>
                    <a href="Products.php" class="btn btn-primary">VER STOCK</a>
                </div>
            </div>
            <div class="card" >
                <img class="card-img-top" src="https://www.barcel.com.mx/themes/custom/barceldos/images/files/chips-fuegov2.png" alt="Image the Chips fuego">
                <div class="card-body">
                    <h5 class="card-title">Chips fuego</h5>
                    <a href="Products.php" class="btn btn-primary">VER STOCK</a>
                </div>
            </div>
            <div class="card" id="Card-Center">
                <img class="card-img-top" src="https://th.bing.com/th/id/R.8592163ffb3566fb87820bd11d51dab8?rik=4NodAZI0mdvkow&pid=ImgRaw&r=0" alt="Image the Dr Peppers cherry">
                <div class="card-body">
                    <h5 class="card-title">Dr Peppers</h5>
                    <a href="Products.php" class="btn btn-primary">VER STOCK</a>
                </div>
            </div>
            <div class="card" id="Card-Top">
                <img class="card-img-top" src="https://th.bing.com/th/id/R.8dc0e0c0a097afa32f8083cfc8d6884e?rik=Pos6Z4u10ebAmA&pid=ImgRaw&r=0" alt="Pizza">
                <div class="card-body">
                    <h5 class="card-title">Pizza</h5>
                    <a href="Products.php" class="btn btn-primary">VER STOCK</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>