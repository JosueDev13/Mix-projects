<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baseSalary = $_POST["baseSalary"];
    $hoursWorked = $_POST["hoursWorked"];
    $bonus = $_POST["bonus"];

    $hourlyRate = $baseSalary / 40; // Asumiendo una semana laboral de 40 horas
    $totalSalary = ($hoursWorked * $hourlyRate) + $bonus;

    echo 'El Salario Final es: $' . number_format($totalSalary, 2);
} else {
    echo 'Error en la solicitud';
}
?>