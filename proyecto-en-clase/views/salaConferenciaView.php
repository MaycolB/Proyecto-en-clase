<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Sala de Conferencia :: Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body class="bg-primary bg-opacity-25">
    <?php include_once "../partials/menu.php"; ?>
    <section class="d-flex flex-column min-vh-100 justify-content-center align-items-center">
        <div class="container">
            <h1>Agregar Sala de Conferencia</h1>
            <div class="row">
                <form action="../controllers/salaConferenciaAddController.php" enctype="multipart/form-data" method="post" class="m-5 needs-validation" novalidate>
                    <input type="hidden" name="action" value="create">
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="text" class="form-control" name="nombreSala" id="nombreSala" placeholder="Ingrese el nombre de la sala" required>
                        <label for="nombreSala" class="form-label">Nombre Sala de Conferencia</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <textarea name="descripcionSala" id="" cols="30" rows="10" class="form-control" required></textarea>
                        <label for="descripcionSala" class="form-label">Descripción</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="number" min="1" max="200" class="form-control" name="capacidad" id="capacidad" placeholder="Ingrese la capacidad " required>
                        <label for="capacidad" class="form-label">Capacidad</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="text" class="form-control" name="ubicacion" id="ubicacion" placeholder="Ingrese la ubicación " required>
                        <label for="ubicacion" class="form-label">Ubicación</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="file" class="form-control" name="foto" id="foto" placeholder="Ingrese la foto" accept=".jpg,.jpeg,.png,.bmp" required>
                        <label for="foto" class="form-label">Foto Sala de Conferencia</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <select class="form-select" name="disponible" id="disponible" required>
                            <option selected disabled value="">Seleccione disponibilidad</option>
                            <option value="1">Si</option>
                            <option value="0">No</option>
                        </select>
                        <label for="disponible" class="form-label">Disponible</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Crear Sala</button>
                </form>
            </div>
        </div>
    </section>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>

</html>