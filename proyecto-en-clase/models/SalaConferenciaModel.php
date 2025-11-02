<?php
require_once "../conf/conexion.php";

function listarSalas()
{

    try {
        $conn = conexionBD();

        $sql = "SELECT ID, Nombre, Descripcion, Capacidad, Ubicacion, FotoSala, Disponible
            FROM salaconferencia";

        $stmt = $conn->prepare($sql);
        $stmt->execute();

        // set the resulting array to associative
        $salas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //var_dump($usuario);

        $html = '';
        foreach ($salas as $sala) {
            $html .= '<div class="col-md-4 mb-3">';
            $html .= '<div class="card mx-auto rounded shadow">';
            $html .= '<img src="../assets/img/salasconferencias/' . $sala['FotoSala'] . '" class="card-img-top" alt="' . $sala['Descripcion'] . '">';
            $html .= '<div class="card-body">';
            $html .= '<h5 class="card-title">' . $sala['Nombre'] . '</h5>';
            $html .= '<p class="card-text">' . $sala['Descripcion'] . '</p>';
            $html .= '<p class="card-text"><strong>Capacidad: </strong>' . $sala['Capacidad'] . '</p>';
            $html .= '<p class="card-text"><strong>Ubicación: </strong>' . $sala['Ubicacion'] . '</p>';           
            $html .= '<p class="card-text"><strong>Disponible: </strong>' . ($sala['Disponible']==1?'Si':'No') . '</p>';           
            $html .= '<p class="card-text"><button type="button" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Reservar
        </button></p>';           
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
        }

        return $html;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}


function insertarSala($nombre, $descripcion, $capacidad, $ubicacion, $fotoSala, $disponible)
{
    try {
        $conn = conexionBD();

        $sql = "INSERT INTO salaconferencia (Nombre, Descripcion, Capacidad, Ubicacion, FotoSala, Disponible)
                VALUES (:nombre, :descripcion, :capacidad, :ubicacion, :fotoSala, :disponible)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':capacidad', $capacidad);
        $stmt->bindParam(':ubicacion', $ubicacion);
        $stmt->bindParam(':fotoSala', $fotoSala);
        $stmt->bindParam(':disponible', $disponible);

        $stmt->execute();

        return true;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

function obtenerListadoSalaConferencia() {
    try {
        $conn = conexionBD();
        $sql = "SELECT ID, Nombre, Descripcion, Capacidad, Ubicacion, FotoSala, Disponible
        FROM salaconferencia";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $salas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $html = '';
        
        foreach ($salas as $sala) {
            $html .= '<tr>';
            $html .= '<td>' . $sala['Nombre'] . '</td>';
            $html .= '<td>' . $sala['Descripcion'] . '</td>';
            $html .= '<td>' . $sala['Capacidad'] . '</td>';
            $html .= '<td>' . $sala['Ubicacion'] . '</td>';
            $html .= '<td>' .'<img style="max-width: 110px;" src="../assets/img/salasconferencias/' . $sala['FotoSala'] . '" class="card-img-top" alt="' . $sala['Nombre'] . '">'. '</td>';
            $html .= '<td>' . ($sala['Disponible']==1?'Si':'No') . '</td>';
            $html .= '<td> 
                        <a class="btn btn-primary" href="editarUsuarioView.php?codUsr=' . $sala['ID'] . '">
                        <i class="bi bi-pencil"></i> Editar
                        </a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" onclick="mostrarModalConfirmacion(\'' . $sala['ID'] . '\',\'' . $sala['Nombre'] . '\')">
                                
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
            </td>';
            $html .= '</tr>';
        }        

        return $html;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

function deleteSalaConferencia($id){
    try{
        $id = (int)$id;
        $conn = conexionBD();
        $sql = "DELETE FROM salaconferencia WHERE ID = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();        

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

