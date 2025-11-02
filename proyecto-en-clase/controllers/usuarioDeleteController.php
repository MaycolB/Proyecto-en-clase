<?php
if (!isset($_GET['idUsr'])){
    header('Location: ../views/listaUsuarioView.php');
}

session_start();
include_once "../models/UsuarioModel.php";

if (deleteUsuario($_GET['idUsr'])){
    $_SESSION['mensaje'] = "Se ha eliminado el Usuario con éxito.";
    header('Location: ../views/listaUsuarioView.php');
}else{
    $_SESSION['mensaje'] = "Existió un problema con la eliminación del Usuario, Vuelva a intentar.";
    header('Location: ../views/listaUsuarioView.php');
}
?>