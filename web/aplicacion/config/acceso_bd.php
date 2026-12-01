<?php
//datos basicos 
$usuaio = getenv("MYSQL_USER");
$contrasenias = getenv("MYSQL_PASSWORD");
$servidor= getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor,$usuaio,$contrasenias,$basedatos);

if(!$bd || $bd ->connect_errno){
    
    paginaError("no se ha podido conectar a mi MYSQL");
    exit;
}

// Codificación acorde a la BD (utf8mb4)
mysqli_set_charset($bd, "utf8mb4");