<?php
// Del código PHP
$respuesta = null;
// Verifica si la solicitud HTTP es de tipo POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtiene los valores enviados a través de POST y los asigna a variables
    $name = $_POST["Txtname"];
    $email = $_POST["TxtCorreo"];
    $dep = $_POST["SelDep"];
    // Verificar si la clave "rdGenero" existe en $_POST antes de intentar acceder a ella
    $genero = isset($_POST["rdGenero"]) ? $_POST["rdGenero"] : "No especificado";
     // Inicializa la variable $preferencias para almacenar las preferencias del usuario
    $preferencias = "Preferencias de $name: ";
     // Verifica si las preferencias de música, deportes, y ocio han sido seleccionadas y las agrega a $preferencias
    if (isset($_POST["ChMusic"])) {
        $preferencias .= $_POST["ChMusic"] . ", ";
    }
    if (isset($_POST["ChDeportes"])) {
        $preferencias .= $_POST["ChDeportes"] . ", ";
    }
    if (isset($_POST["ChOcio"])) {
        $preferencias .= $_POST["ChOcio"] . ", ";
    }
 // Genera la respuesta con los datos del usuario 
    $respuesta = "Los datos han sido ingresados correctamente.\n";
    $respuesta .= "El nombre es {$name}:\n";
    $respuesta .= "Su correo es {$email}:\n";
    $respuesta .= "El departamento al que pertenece es {$dep}:\n";
    $respuesta .= "tiene las siguientes preferencias:\n";
    $respuesta .= rtrim($preferencias, ", "); // Eliminar la última coma y espacio

} else {
    // Redirecciona a otra página si la solicitud no es de tipo POST
    header("Location: Ejemplo1ajax.php");
    exit;// Detiene la ejecución del script
}
// Imprime los datos enviados
echo $respuesta;

?>