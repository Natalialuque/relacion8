<?php 
date_default_timezone_set('Europe/Madrid'); //para el tema de las horas 

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO","desarrollo"); //en "produccion o en desarrollo



if (MODO_TRABAJO=="produccion")
    error_reporting(0);
    else 
        error_reporting(E_ALL);  

spl_autoload_register(function ($clase){
    //la carga de la carpeta scripts donde tenemos la carpeta clases 
    $ruta=RUTABASE."/scripts/clases/";
    $fichero=$ruta."$clase.php";

    
    if (file_exists($fichero)) {
        require_once($fichero);
    }
    
    else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});
// La clase tiene que existir ANTES de abrir la sesión
require_once(RUTABASE."/aplicacion/clases/RegistroTexto.php");

//Para las sesiones 
session_start();

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include(RUTABASE."/scripts/librerias/validacion.php");
require_once(RUTABASE."/aplicacion/config/acceso_bd.php");


mysqli_report(MYSQLI_REPORT_ERROR);




//creo todos los objetos que necesita mi aplicación

/**
 * Dos constantes para los los colores del texto y los colores del fondo
 */
const COLORESTEXTO = [
    "Negro" => "black",
    "Azul" => "blue",
    "Blanco" => "white",
    "Rojo" => "red"
];

const COLORESFONDO = [
    "Blanco" => "white",
    "Rojo" => "red",
    "Verde" => "green",
    "Amarillo" => "yellow",
    "Gris" => "gray"
];


//Crea una instancia de cada una de nuestras clases 
$acl = new ACLBD($servidor,$usuario,$contrasenias,$basedatos);;
$acceso = new Acceso();