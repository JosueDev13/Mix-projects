<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="CSS/Stylr.css">
    <title>Formulario</title>
</head>
<body>
<div class="registration-form">
        <form>
            <div class="form-group">
                <input type="text" class="form-control item" id="Name" name="Name" placeholder="Ingresa tu nombre completo">
            </div>
            <div class="form-group">
           <textarea>
            
           </textarea>
            </div>
            <div class="form-group">
                <input type="Email" class="form-control item" id="Email" name="Email" placeholder="Ingresa tu correo">
            </div>
            <div class="form-group">
            <p class="text-start" id="text1">¿Cuáles son tus preferencias?</p>
            <div class="form-check form-check-inline item">
            <input class="form-check-input" type="checkbox" id="CheckDep" value="Deportes">
            <label class="form-check-label" for="CheckDep">Deportes</label>
            </div>
            <div class="form-check form-check-inline item" >
            <input class="form-check-input" type="checkbox" id="CheckMusic" value="Música">
            <label class="form-check-label" for="CheckMusic">Música</label>
            </div>
            <div class="form-check form-check-inline item">
            <input class="form-check-input" type="checkbox" id="CheckPrograming" value="Programación">
            <label class="form-check-label" for="CheckPrograming">Programación</label>
            </div>
            <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="CheckOtro" value="Otros">
            <label class="form-check-label" for="CheckOtro">Otros</label>
            </div>
            </div>
            <div class="form-group">
            <p class="text-start" id="text1">¿De qué departamento eres?</p>
            <select class="form-select item" aria-label="Default select example">
            <option selected>Departamentos</option>
            <option value="Nuevo Cuscatlán">Nuevo Cuscatlán</option>
            </select>
            <div class="form-group">
        <p class="text-start" id="text1">¿Cuál es tu genero?</p>
        <input class="form-check-input " type="radio" name="flexRadioDefault" id="RdGenero" name="RdGenero" value="Masculino">
        <label class="form-check-label" for="Masculino" id="Genero">
        Masculino
         </label>
        <input class="form-check-input" type="radio" name="flexRadioDefault" id="RdGenero" name="RdGenero" value="Femenino">
        <label class="form-check-label" for="Femenino" id="Genero">
        Femenino
         </label>
        </div>
        <br>
            <div class="form-group">
                <button type="button" class="btn btn-success" id="BtnProcesar" name="BtnProcesar">Procesar infromación</button>
            </div>
        </form>
    </div>

    <div class="form-group">
                            <textarea name="txtMsg" class="form-control" placeholder="Your Message *" style="width: 100%; height: 150px;"></textarea>
                        </div>
</body>
</html>