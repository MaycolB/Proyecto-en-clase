<?php

if (!(isset($_POST['action']) && isset($_POST['codUsuario']) && isset($_POST['name']) && isset($_POST['username']) && isset($_POST['password']) && isset($_POST['userType']))) {
    header('Location: ../views/listaUsuarioView.php');    
}

session_start();
include_once "../models/UsuarioModel.php";

if (crudUsuario($_POST['action'],$_POST['name'],$_POST['username'],$_POST['password'],$_POST['userType'], $_POST['codUsuario'])){
    $_SESSION['mensaje'] = "Se ha modificado el Usuario ".$_POST['name']."  con éxito.";
    
}else{
    $_SESSION['mensaje'] = "Existió un problema con la actualización del usuario ".$_POST['name'].", Vuelva a intentar.";
}
header('Location: ../views/listaUsuarioView.php');
?>