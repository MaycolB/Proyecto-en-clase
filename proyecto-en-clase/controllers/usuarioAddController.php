<?php
if (!(isset($_POST['user']) and isset($_POST['username'])  and isset($_POST['password']) and isset($_POST['userType']) and isset($_POST['action']))){
    header('Location: ../views/usuarioView.php');
}

session_start();
include_once "../models/UsuarioModel.php";

if (crudUsuario($_POST['action'],$_POST['name'],$_POST['username'],$_POST['password'],$_POST['userType'])){
    $_SESSION['mensaje'] = "Se ha registrado su Usuario con éxito.";
    header('Location: ../views/listarUsuariosView.php');
}else{
    $_SESSION['mensaje'] = "Existió un problema con su registro, Vuelva a intentar.";
    header('Location: ../views/usuarioView.php');
}
?>