<?php
if (!(isset($_POST['nombreSala']) and isset($_POST['descripcionSala'])  and isset($_POST['capacidad']) and isset($_POST['ubicacion']) and isset($_POST['disponible']))){
    header('Location: ../views/salaConferenciaView.php');
}

session_start();
include_once "../models/SalaConferenciaModel.php";

//function insertarSala($nombre, $descripcion, $capacidad, $ubicacion, $fotoSala, $disponible);

if (insertarSala($_POST['nombreSala'],$_POST['descripcionSala'],$_POST['capacidad'],$_POST['ubicacion'],$foto,$_POST['disponible'])){
    $_SESSION['mensaje'] = "Se ha registrado a Sala de conferencia con éxito.";
    header('Location: ../views/listaSalaConferenciaView.php');
}else{
    $_SESSION['mensaje'] = "Existió un problema con el registro de la Sala de Conferencia, Vuelva a intentar.";
    header('Location: ../views/salaConferenciaView.php');
}
?>