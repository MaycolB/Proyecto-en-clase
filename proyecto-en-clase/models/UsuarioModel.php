<?php
require_once "../conf/conexion.php";

function validaIngreso($email, $contrasena)
{

    try {
        $conn = conexionBD();

        $sql = "SELECT ID, Nombre, Email, Contrasena, TipoUsuario
            FROM usuario
            WHERE Email= :email";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // set the resulting array to associative
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        //var_dump($usuario);

        //if ($usuario['Contrasena'] == $contrasena) {
        if (password_verify($contrasena, $usuario['Contrasena'])) {
            return $usuario;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function registrarUsuario($nombre, $email, $contrasena){
    try{
        $conn = conexionBD();
        $sql = "INSERT INTO usuario 
                (ID, Nombre, Email, Contrasena, TipoUsuario)
                VALUES
                (:id,:nombre,:email,:contrasena, :tipo)";

        $stmt = $conn->prepare($sql);

        $id = 0; 
        $tipo= 'UsuarioRegular';
        $contrasena = password_hash($contrasena,PASSWORD_DEFAULT); // Encriptar contraseña

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':contrasena', $contrasena);
        $stmt->bindParam(':tipo', $tipo);
        return $stmt->execute();        

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

function crudUsuario($action, $nombre, $email, $contrasena, $userType, $id = 0){
    try{
        $conn = conexionBD();
        $sql = "";
        $tipo = $userType;
        $contrasena = password_hash($contrasena,PASSWORD_DEFAULT); // Encriptar contraseña

        switch($action){
            case 'create':
                $sql = "INSERT INTO usuario 
                        (ID, Nombre, Email, Contrasena, TipoUsuario)
                        VALUES
                        (:id,:nombre,:email,:contrasena, :tipo)";
                break;
            case 'update':
                // Asegúrate de tener un ID válido para actualizar
                $sql = "UPDATE usuario 
                        SET Nombre = :nombre, Contrasena = :contrasena, TipoUsuario = :tipo
                        WHERE ID = :id";
                break;
            case 'delete':
                // Asegúrate de tener un ID válido para eliminar
                $sql = "DELETE FROM usuario WHERE ID = :id";
                break;
        }
        
        $stmt = $conn->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':contrasena', $contrasena);
        $stmt->bindParam(':tipo', $tipo);
        return $stmt->execute();        

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

function deleteUsuario($id){
    try{
        $id = (int)$id;
        $conn = conexionBD();
        $sql = "DELETE FROM usuario WHERE ID = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();        

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

function obtenerListadoUsuarios() {
    try {
        $conn = conexionBD();
        $sql = "SELECT ID, Nombre, Email, TipoUsuario FROM usuario";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $html = '';
        
        foreach ($usuarios as $usuario) {
            $html .= '<tr>';
            $html .= '<td>' . $usuario['Nombre'] . '</td>';
            $html .= '<td>' . $usuario['Email'] . '</td>';
            $html .= '<td>' . $usuario['TipoUsuario'] . '</td>';
            $html .= '<td> 
                        <a class="btn btn-primary" href="editarUsuarioView.php?codUsr=' . $usuario['ID'] . '">
                        <i class="bi bi-pencil"></i> Editar
                        </a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" onclick="mostrarModalConfirmacion(\'' . $usuario['ID'] . '\',\'' . $usuario['Nombre'] . '\')">
                                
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

function obtenerUsuario($id) {
    try {
        $conn = conexionBD();
        $sql = "SELECT ID, Nombre, Email, Contrasena, TipoUsuario FROM usuario WHERE ID = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        return $usuario;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return false;
    }
}

/* if ($usuario = validaIngreso('admin@email.com','6543210')){
    var_dump($usuario);
}else{
    echo 'Datos incorrectos!!';
} */
