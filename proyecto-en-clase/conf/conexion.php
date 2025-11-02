<?php

require_once "../environment/env.php";

function conexionBD()
{
  try {
    $conn = new PDO("mysql:host="._SERVERNAME.";dbname="._DBNAME, _USERNAME, _PASSWORD);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully";
    return $conn;
  } catch (PDOException $e) {
    //echo "Connection failed: " . $e->getMessage();
    exit("Connection failed: " . $e->getMessage());
  }
}

/* if (conexionBD()){
  echo "Conexión Válida!!";
} */
?>