<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
//dibuja la plantilla de la vista
//barra de ubicacion logica que nos indica donde estamos
 $ubicacion = [
 "pagina principal"=> "../../index.php",
 "Tabla Usuarios"=> "./index.php"

];
/**
 * VERIFICACION DE USUARIOS 
 */

// verificamos que haya usuario 
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// Verificiamos que tiene permiso 2
if(!$acceso->puedePermiso(2)){
     paginaError("No tienes permiso para acceder a esta página");
     exit;
}

//cerramos sesion y redirigimos al index 
if(isset($_POST["cerrarSesion"])) {
    $acceso->quitarRegistroUsuario();
     header("Location: /index.php");
     exit;
};

/**
 * CONEXION A LA BASE DE DATOS 
 */
/**
 * Verificar que conecta 
 * @var mysqli $bd 
 * */
$res = mysqli_query($bd, "SELECT COUNT(*) AS total FROM usuarios");
print_r(mysqli_fetch_assoc($res));

//////////////////////////////////////////////////////////////////////////////////
inicioCabecera("RELACION 8-9");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION-RELACION 8/9",$ubicacion);
cuerpo(); //llamo a la vista
finCuerpo();
////////////////////////////////////////////////////////////////////////////

function cabecera() {}
//vista
function cuerpo()
{
?>

<?php
}

/**
 * FUNCION DE TABLA DONDE LA MOSTRAMOS COMPLETA 
 */

function tablaCompleta(){

}

/**
 * FUNCION DE TABLA DONDE LA MOSTRAMOS LOS FILTRADOS
 */

function tablaFiltrados(){
    
}

//definimos la tabla en la cabecera 
$tabla = [

];