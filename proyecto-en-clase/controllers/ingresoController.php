<?php
    if (!(isset($_POST['Email']) and isset($_POST['userPassword']))){
        header('Location: ../index.php');
    }
    session_start();

    include_once "../models/UsuarioModel.php";

    if ($usr = validaIngreso($_POST['Email'],$_POST['userPassword'])){
        //echo "Ingreso con exito";
        $_SESSION['idUser'] = $usr['ID'];
        $_SESSION['nombreUser'] = $usr['Nombre'];
        $_SESSION['EmailUser'] = $usr['Email'];
        $_SESSION['TipoUser'] = $usr['TipoUsuario'];

        header('Location: ../views/mainView.php');
    }else{
        $_SESSION['mensaje'] = "Usuario y/o contraseña no coinciden.";
        header('Location: ../index.php');
    }

?>