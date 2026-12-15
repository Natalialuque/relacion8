<?php
//datos basicos 
$usuario = getenv("MYSQL_USER");
$contrasenias = getenv("MYSQL_PASSWORD");
$servidor= getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");



$bd = mysqli_connect($servidor,$usuario,$contrasenias,$basedatos);

if(!$bd || $bd ->connect_errno){
    
     paginaError("no se ha podido conectar a mi MYSQL");
     exit;
 }

// // Codificación acorde a la BD (utf8mb4)
 mysqli_set_charset($bd, "utf8mb4");


//PARA VERIFICAR QUE ME FUNCIONA LA CONEXIONA LA BASE DE DATOS
// $res = mysqli_query($bd, "SELECT COUNT(*) AS total FROM usuarios");
// print_r(mysqli_fetch_assoc($res));