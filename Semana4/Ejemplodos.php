<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora de Salario</title>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
</head>
<body>
<h2>Calculadora de Salario</h2>
<form id="salaryForm">
  <label for="baseSalary">Salario Base:</label>
  <input type="number" id="baseSalary" name="baseSalary" required><br><br>

  <label for="hoursWorked">Horas Trabajadas:</label>
  <input type="number" id="hoursWorked" name="hoursWorked" required><br><br>

  <label for="bonus">Bono:</label>
  <input type="number" id="bonus" name="bonus" required><br><br>

  <button type="button" id="calculateBtn">Calcular Salario</button>
</form>

<p id="result"></p>

<script>
$("#calculateBtn").on("click", function() {
  var baseSalary = parseFloat($("#baseSalary").val());
  var hoursWorked = parseFloat($("#hoursWorked").val());
  var bonus = parseFloat($("#bonus").val());

  $.ajax({
    url: 'calcularSalario.php',
    method: 'POST',
    data: { baseSalary: baseSalary, hoursWorked: hoursWorked, bonus: bonus },
    success: function(response) {
      $("#result").html(response);
    },
    error: function() {
      $("#result").html('Error al procesar la solicitud.');
    }
  });
});
</script>
</body>
</html>