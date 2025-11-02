<?php
session_start();
include_once "../models/SalaConferenciaModel.php";
$datos = obtenerListadoSalaConferencia();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Salas de Conferencias :: Sistema de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body class="bg-primary bg-opacity-25">
    <?php include_once "../partials/menu.php"; ?>
    <section class="d-flex flex-column min-vh-100 justify-content-center align-items-center">
        <div class="container">
        <?php
                                if (isset($_SESSION['mensaje'])){
                            ?>                            
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <?php 
                                    echo $_SESSION['mensaje'];
                                    unset($_SESSION['mensaje']);  
                                ?>                                
                            </div>
                            <?php
                                }//end if
                            ?>
            <h1>Listado de Salas de Conferencias</h1>
            <div class="row">
                <table class="table table-hover table-responsive table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Capacidad</th>
                            <th>Ubicación</th>
                            <th>Foto</th>
                            <th>Disponible</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td>John Doe</td>
                            <td>johndoe@example.com</td>
                            <td>Admin</td>
                            <td>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" onclick="mostrarModalConfirmacion()">
                                
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr> -->
                        <?php echo $datos; ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <span id="preguntaSala"></span>                    
                </div>
                <div class="modal-footer">
                    <input type="text" name="hidCodigo" id="hidCodigo" value="0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="eliminarSala()">Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function mostrarModalConfirmacion(codigo,nombre) {
            console.log('Cod.Sala: '+codigo);
            console.log('Nom.Sala: '+nombre);
            //$('#hidCodigo').val(codigo);
            document.getElementById('hidCodigo').value = codigo;
            document.getElementById('preguntaSala').innerHTML = '¿Estás seguro de que deseas eliminar la Sala '+nombre+'?';
            $('#confirmDeleteModal').modal('show');
        }
        function eliminarSala(){
            console.log('Eliminar Sala');
            var codigo = document.getElementById('hidCodigo').value;
            console.log('Cod.Sala: '+codigo);
            window.location.href = '../controllers/SalaConferenciaDeleteController.php?idSala='+codigo;
        }
    </script>

</body>

</html>