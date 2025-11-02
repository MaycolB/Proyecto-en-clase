<?php
if (!isset($_GET['idSala'])){
    header('Location: ../views/listaSalaConferenciaView.php');
}

session_start();
include_once "../models/SalaConferenciaModel.php";

if (deleteSalaConferencia($_GET['idSala'])){
    $_SESSION['mensaje'] = "Se ha eliminado la Sala de Conferencia con éxito.";    
}else{
    $_SESSION['mensaje'] = "Existió un problema con la eliminación de la Sala de Conferencia, Vuelva a intentar.";
}

header('Location: ../views/listaSalaConferenciaView.php');
?>