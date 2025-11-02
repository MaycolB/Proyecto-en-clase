<?php
if (!(isset($_POST['userName']) and isset($_POST['userPassword']) and isset($_POST['email']))){
    header('Location: ../registrarse.php');
}
session_start();
include_once "../models/UsuarioModel.php";

if (registrarUsuario($_POST['userName'],$_POST['email'],$_POST['userPassword'])){
    $_SESSION['mensaje'] = "Se ha registrado su Usuario con éxito. Ingrese a nuestro Sistema.";
    header('Location: ../index.php');
}else{
    $_SESSION['mensaje'] = "Existió un problema con su registro, Vuelva a intentar.";
    header('Location: ../registrase.php');
}
?>