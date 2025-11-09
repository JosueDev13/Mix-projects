<?php

abstract class Empleado {
    protected $nombre;
    protected $apellido;
    protected $fechaNacimiento;
    protected $sexo;

    public function __construct($nombre, $apellido, $fechaNacimiento, $sexo) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->sexo = $sexo;
    }

    abstract public function agregar();
    abstract public function modificar();
    abstract public function eliminar();
    abstract public function consultar();
}

class EmpleadoForm {
    public function mostrarFormulario() {
        // Aquí se puede generar el formulario HTML para ingresar la información del empleado
        echo '<form action="procesar_formulario.php" method="post">';
        echo '<label>Nombre:</label><input type="text" name="nombre"><br>';
        echo '<label>Apellido:</label><input type="text" name="apellido"><br>';
        echo '<label>Fecha de Nacimiento:</label><input type="date" name="fecha_nacimiento"><br>';
        echo '<label>Sexo:</label>';
        echo '<select name="sexo">';
        echo '<option value="M">Masculino</option>';
        echo '<option value="F">Femenino</option>';
        echo '</select><br>';
        echo '<input type="submit" value="Enviar">';
        echo '</form>';
    }
}

// Ejemplo de uso del formulario
$empleadoForm = new EmpleadoForm();
$empleadoForm->mostrarFormulario();

?>
