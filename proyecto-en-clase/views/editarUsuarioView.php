<?php
session_start();
include_once "../models/UsuarioModel.php";

if (!isset($_GET['codUsr'])) {
    header('Location: listaUsuarioView.php');
}

$usuario = obtenerUsuario($_GET['codUsr']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario :: Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body class="bg-primary bg-opacity-25">
    <?php include_once "../partials/menu.php"; ?>
    <section class="d-flex flex-column min-vh-100 justify-content-center align-items-center">
        <div class="container">
            <h1>Editar Usuario</h1>
            <div class="row">
                <form action="../controllers/usuarioUpdController.php" method="post" class="m-5 needs-validation" novalidate>
                    <input type="hidden" name="action" value="update">
                    <input type="text" name="codUsuario" value="<?php echo $_GET['codUsr']; ?>">
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Ingrese su nombre" value="<?php echo $usuario['Nombre']; ?>" required>
                        <label for="name" class="form-label">Nombre</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="text" class="form-control" name="username" id="username" value="<?php echo $usuario['Email']; ?>" placeholder="Ingrese su nombre de usuario" readonly required>
                        <label for="username" class="form-label">Usuario</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <input type="password" class="form-control" name="password" id="password" value="<?php echo $usuario['Contrasena']; ?>"  placeholder="Ingrese su contraseña" required>
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <div class="form-floating mt-3 mb-3 position-relative">
                        <select class="form-select" name="userType" id="userType" required>
                            <option selected disabled value="">Seleccione el tipo de usuario</option>
                            <option value="Administrador" <?php echo ($usuario['TipoUsuario']=='Administrador')?'selected':''; ?>>Administrador</option>
                            <option value="UsuarioRegular" <?php echo ($usuario['TipoUsuario']=='UsuarioRegular')?'selected':''; ?> >Regular</option>
                        </select>
                        <label for="userType" class="form-label">Tipo Usuario</label>
                        <div class="valid-tooltip">
                            Looks good!
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Actualizar Usuario</button>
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