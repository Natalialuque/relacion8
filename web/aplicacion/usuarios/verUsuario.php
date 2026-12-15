<?php
// Cargamos la cabecera: sesión, $bd (base de datos), $acl y $acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

// Solo sirven para que el editor no subraye estas variables
/** @var mysqli $bd */
/** @var ACLBD $acl */
/** @var Acceso $acceso */



/**
 * VERIFICACION DE USUARIOS 
 */
// Si no ha iniciado sesión, lo mandamos al login
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// Para VER un usuario solo hace falta el permiso 2
if (!$acceso->puedePermiso(2)) {
    paginaError("No tienes permiso para acceder a esta página");
    exit;
}

// Si ha pulsado cerrar sesión, lo quitamos y vamos al inicio
if (isset($_POST["cerrarSesion"])) {
    $acceso->quitarRegistroUsuario();
    header("Location: /index.php");
    exit;
}


/**
 * DEBEMOS DE SACAR QUE USUARIO QUEREMOS VER MEDIANTE EL CODIGO 
 */

// El código llega por la URL: verUsuario.php?cod_usuario=3
$cod = intval($_GET["cod_usuario"] ?? 0);

// Buscamos ese usuario en la tabla usuarios
$resultado = $bd->query("SELECT * FROM usuarios WHERE cod_usuario = $cod");

// Comprobamos que la consulta ha funcionado
if (!$resultado) {
    paginaError("Error al consultar la base de datos");
    exit;
}

// Sacamos la fila
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    paginaError("El usuario indicado no existe");
    exit;
}

/**
 * PREPARAMOS TODOS LOS DATOS A MOSTRAR EN UN FORMULARIO MAS TARDE 
 */

//  El role NO está en la tabla usuarios, está en la ACL.
//  Con el nick sacamos el código en la ACL, con ese código su role,
//  y con el código del role su nombre.
$nombreRole = "Sin role";
$codAcl = $acl->getCodUsuario($usuario["nick"]);

if ($codAcl !== false) {
    $codRole = $acl->getUsuarioRole($codAcl);
    $roles = $acl->dameRoles(); // [codigo => nombre]
    $nombreRole = $roles[$codRole] ?? "Sin role";
}

// La fecha viene como Y-m-d y la queremos como d/m/Y
$fecha = "";
$objetoFecha = DateTime::createFromFormat("Y-m-d", $usuario["fecha_nacimiento"] ?? "");
if ($objetoFecha) {
    $fecha = $objetoFecha->format("d/m/Y");
}

// Foto: si no tiene, o el archivo no existe, ponemos la de por defecto
// $foto guarda la ruta completa de la imagen que se va a mostrar
$nombreFoto = basename($usuario["foto"] ?? "");

if ($nombreFoto !== "" && file_exists(RUTABASE . "/imagenes/fotos/" . $nombreFoto)) {
    $foto = "/imagenes/fotos/" . rawurlencode($nombreFoto);
} else {
    $foto = "/imagenes/defecto.png";
}

// Lo que se va a mostrar
// OJo = lo que va entre [ ] es el nombre de la columna en tu tabla
$campos = [
    "Nombre"           => $usuario["nombre"],
    "Nif"              => $usuario["nif"],
    "Dirección"        => $usuario["direccion"],
    "Población"        => $usuario["poblacion"],
    "Provincia"        => $usuario["provincia"],
    "Código postal"    => $usuario["cp"],
    "Fecha nacimiento" => $fecha,
    "Rol"              => $nombreRole
];

// Los botones de modificar y borrar solo salen con el permiso 3
$puedeEditar = $acceso->puedePermiso(3);



//////////////////////////////////////////////////////////////////////////////////
// Barra de ubicación: dónde estamos
$ubicacion = [
    "Inicio"      => "../../index.php",
    "Usuarios"    => "./index.php",
    "Ver usuario" => "./verUsuario.php?cod_usuario=$cod"
];

inicioCabecera("Ver usuario");
cabecera();
finCabecera();
inicioCuerpo("DATOS DE USUARIO", $ubicacion);
cuerpo($campos, $foto, $cod, $puedeEditar, (bool)$usuario["borrado"]);
finCuerpo();
//////////////////////////////////////////////////////////////////////////////////

// Aquí irían estilos propios de esta página (no hay)
function cabecera()
{
?>
    
<?php
}
/**
 * FORMULARIO VER DONDE APARECEN LOS CAMPOS DE USUARIO RELLENO, DONDE NO PODEMOS ESCRIBIR 
 *
 * @param array $campos
 * @param string $foto
 * @param integer $cod
 * @param boolean $puedeEditar
 * @param boolean $borrado
 * @return void
 */
function cuerpo(array $campos, string $foto, int $cod, bool $puedeEditar, bool $borrado)
{
    ?>
    <h3>DATOS DE USUARIO</h3>
    <?php
?>
    <form>
        <?php foreach ($campos as $etiqueta => $valor) { ?>
            <label><?= $etiqueta ?>:
                <!-- readonly = se ve, pero no se puede escribir -->
                <input type="text" size="40" readonly
                       value="<?= str_replace('"', '&quot;', $valor ?? "") ?>">
            </label><br>
        <?php } ?>

        <p>Foto:<br>
            <img src="<?= $foto ?>" alt="Foto de usuario" width="100">
        </p>
    </form>

        <div class="acciones">
    <?php if ($puedeEditar) { ?>
        <a href="modificarUsuario.php?cod_usuario=<?= $cod ?>">
            <button type="button">
                <img src="/imagenes/24x24/modificar.png" alt="" width="16"> Modificar Usuario
            </button>
        </a>

        <?php if (!$borrado) { ?>
            <a href="borrarUsuario.php?cod_usuario=<?= $cod ?>">
                <button type="button">
                    <img src="/imagenes/24x24/borrar.png" alt="" width="16"> Borrar Usuario
                </button>
            </a>
        <?php } ?>
    <?php } ?>

    <a href="index.php">
        <button type="button">Volver a usuarios</button>
    </a>
    </div>
<?php
}