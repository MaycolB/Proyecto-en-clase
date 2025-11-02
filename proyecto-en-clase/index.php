<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso :: Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body class="bg-primary bg-opacity-25">
    <nav class="navbar bg-primary navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="assets/img/logo.png" alt="Bootstrap" width="30" height="24"> Sistema de Reservas
            </a>
        </div>
    </nav>
    <section class="d-flex flex-column min-vh-100 justify-content-center align-items-center">
        <div class="container">
            <div class="col-md-10 mx-auto rounded shadow bg-white">
                <div class="row">
                    <div class="col-md-6">
                        <div class="m-5 text-center">
                            <h1>Bienvenido!</h1>

                        </div>
                        <form action="controllers/ingresoController.php" method="post" class="m-5 needs-validation" novalidate>
                            <div class="form-floating mt-3 mb-3 position-relative">
                                <input type="email" class="form-control" name="Email" id="Email" placeholder="Ingrese Email" required>
                                <label for="Email" class="form-label">Email</label>
                                <div class="valid-tooltip">
                                    Válido.
                                </div>
                                <div class="invalid-tooltip">
                                    Por favor rellene este campo.
                                </div>
                            </div>
                            <div class="form-floating mt-3 mb-3 position-relative">
                                <input type="password" class="form-control" name="userPassword" id="userPassword" placeholder="Ingrese Contraseña" required>
                                <label for="userPassword" class="form-label">Contraseña</label>
                                <div class="valid-tooltip">
                                    Válido.
                                </div>
                                <div class="invalid-tooltip">
                                    Por favor rellene este campo.
                                </div>
                            </div>
                            <?php
                                if (isset($_SESSION['mensaje'])){
                            ?>                            
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php 
                                    echo $_SESSION['mensaje'];
                                    unset($_SESSION['mensaje']);  
                                ?>                                
                            </div>
                            <?php
                                }//end if
                            ?>
                            <div class="form-check mb-3">
                                <label class="form-check-label">
                                    <input class="form-check-input" type="checkbox" name="remember"> Recuerdame
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary">Ingresar</button>

                        </form>
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <div>
                            <img src="assets/img/login.svg" alt="login" class="img-fluid p-5">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="footer mt-auto bg-primary bg-opacity-10 text-center py-sm-3 shadow fixed-bottom">
        <div class="container">
            <p class="text-muted"> Copyright © 2023 Programación de Aplicaciones Web. Todos los derechos reservados</p>
        </div>
    </footer>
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