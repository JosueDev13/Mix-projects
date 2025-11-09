<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arreglos</title>
</head>
<body>
    <?php
    /*
    Estructura de control
    Arreglos de tipo: 

    indexados por numero 
    y Asociados.
    
    Primer ejemplo de Arreglos:
    */

/*Arreglos simples*/ 
/*
$Arreglo = array(); //Arreglo vacio
$Arreglo2= array("Hola ",10,1200.35,true); //Array llenado con datos
*/
//Otra forma de Array

$Arreglo3 [] = "Primer valor";

//Llenados
$Arreglo[0] = "Primer valor";
$Arreglo[1] = "Segundo valor";
$Arreglo[2] = 10;
$Arreglo[3] = 3.141592654;
$Arreglo[90] = true;
$Arreglo2[] = true;


//sizeof  para ver cuantos elementos hay

/*

Primera Forma ciclo For

for($i=0; $i<sizeof($Arreglo); $i ++){
    echo "Item" . $i . "=" . $Arreglo[$i] . "<br>";
}
var_dump($Arreglo);*/

/*
con Sizeof para conteo

for($i=0; $i<sizeof($Arreglo) -1; $i ++){
    echo "Item" . $i . "=" . $Arreglo[$i] . "<br>";
}*/
/*
Uno con Count

for($i=0; $i<count($Arreglo)-1; $i ++){
    echo "Item" . $i . "=" . $Arreglo[$i] . "<br>";
}
var_dump($Arreglo);*/

//Con foreach
/*
for($i=0; $i<count($Arreglo) -1; $i ++){
    echo "Item" . $i . "=" . $Arreglo[$i] . "<br>";
}
echo "<hr>";

foreach ($Arreglo as $indice => $valor){

    echo "Item $Arreglo as $indice = $valor <br>";
}*/
//Con while empresion
/*
$flag = 1;
while($flag <= count($Arreglo)){
echo "Item $flag = " . $Arreglo[$falg]. "<br>";
$flag++;
}*/

//Arreglos asociativas
echo "<hr>";
$data = array("carnet"=> "101622"
,"Nombre:" => "Josue", 
1=> "Ultimo valor");

echo "<hr>";

$nuevo_valor =  array("carnet"=> "12342"
,"Nombre:" => "Josue", 
1=> "Ultimo valor");

foreach ($data as $indice => $valor){
    echo "Item $indice = $valor <br>";
    }
/*
$data[]= "Josue Saib";*/
?>
</body>
</html>