<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");


//barra de ubicacion logica que nos indica donde estamos
 $ubicacion = [
 "pagina principal"=> "../../index.php",
 "relacion 1"=> "./index.php",
 "Ejercicio 1"=>"ejercicio1.php"

 ];



//datos basicos 
$usuaio = getenv("MYSQL_USER");
$contrasenias = getenv("MYSQL_PASSWORD");
$servidor= ("localhost:3307");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor,$usuaio,$contrasenias,$basedatos);

if($bd ->connect_errno){
    
    paginaError("no se ha podido conectar a mi MYSQL");
    exit;
}

//establecemos mi lenguaje 
$bd -> set_charset("utf8");

$consulta = mysqli_query($bd,"SELECT * FROM personas");

//Me devuelve un objeto de tipo mysql, con esto obtengo la primera fila de mi consulta
$fila = mysqli_fetch_assoc($consulta);

inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION",$ubicacion);
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************
////vista cabecera donde podemos ver otros enlaces 

function cabecera() {}
//vista
function cuerpo()
{
?>
<?php
}
