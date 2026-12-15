<?php
// Cargamos la cabecera: sesión, $bd (base de datos), $acl y $acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

// Solo sirven para que el editor no subraye estas variables
/** @var mysqli $bd */
/** @var ACLBD $acl */
/** @var Acceso $acceso */

/**
 * VERIFICACIÓN DE USUARIOS
 */

// Si no ha iniciado sesión, lo mandamos al login
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// Para borrar hacen falta los permisos 2 Y 3
if (!$acceso->puedePermiso(2) || !$acceso->puedePermiso(3)) {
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
 * CONTROLADOR
 */

const CARPETA_FOTOS = "/imagenes/fotos/";       // carpeta física de las fotos
const FOTO_DEFECTO = "/imagenes/defecto.png";   // foto si no hay otra

// El codigo llega por la URL: borrarUsuario.php?cod_usuario=3
$cod = intval($_GET["cod_usuario"] ?? 0);

// Buscamos el usuario en la tabla usuarios
$resultado = $bd->query("SELECT * FROM usuarios WHERE cod_usuario = $cod");

// Comprobamos que la consulta ha funcionado
if (!$resultado) {
    paginaError("Error al consultar la base de datos");
    exit;
}

//Sacamos la fila
$usuario = $resultado->fetch_assoc();

if (!$usuario) {
    paginaError("El usuario indicado no existe");
    exit;
}

//verificamos si esta borrado
if ($usuario["borrado"]) {
    paginaError("El usuario ya está borrado");
    exit;
}

//Buscamos el usuario que llega en la acl y si no existe da error 
$codAcl = $acl->getCodUsuario($usuario["nick"]);

if ($codAcl === false) {
    paginaError("El usuario no existe en la ACL");
    exit;
}


$error = "";

/**
 * BOTON CONFIRMAR --> cuando pulsamos el boton de confirmar borrado NO se eliman tal cual, ponemos el borrado a 1
 */
if (isset($_POST["confirmar"])) {

    // Borrado LÓGICO en la tabla usuarios: borrado pasa a 1
    $correcto = $bd->query("UPDATE usuarios SET borrado = 1 WHERE cod_usuario = $cod");

    if ($correcto) {
        // Borrado lógico también en la ACL, para que no pueda iniciar sesión
        $acl->setBorrado($codAcl, true);

        // Todo correcto: volvemos al listado
        header("Location: index.php");
        exit;
    }

    $error = "No se ha podido borrar el usuario.";
}

/**
 * Mostramos de nuevo los datos
 */

// Nombre del rol (está en la ACL): código de role -> nombre
$roles = $acl->dameRoles();
$nombreRole = $roles[$acl->getUsuarioRole($codAcl)] ?? "Sin role";

// La fecha viene como Y-m-d y la queremos como d/m/Y
$fecha = "";
$objetoFecha = DateTime::createFromFormat("Y-m-d", (string)$usuario["fecha_nacimiento"]);
if ($objetoFecha)
    $fecha = $objetoFecha->format("d/m/Y");

// Foto: la del usuario o la de por defecto
$nombreFoto = basename((string)$usuario["foto"]);
if ($nombreFoto !== "" && file_exists(RUTABASE . CARPETA_FOTOS . $nombreFoto))
    $rutaFoto = CARPETA_FOTOS . rawurlencode($nombreFoto);
else
    $rutaFoto = FOTO_DEFECTO;

// Lo que se va a mostrar: "Etiqueta" => valor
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

//////////////////////////////////////////////////////////////////////////////////
// Barra de ubicación: dónde estamos
$ubicacion = [
    "Inicio"          => "../../index.php",
    "Usuarios"        => "./index.php",
    "Borrar usuario"  => "./borrarUsuario.php?cod_usuario=$cod"
];

inicioCabecera("Borrar usuario");
cabecera();
finCabecera();
inicioCuerpo("BORRAR USUARIO", $ubicacion);
cuerpo($campos, $rutaFoto, $cod, $error);
finCuerpo();
//////////////////////////////////////////////////////////////////////////////////

function cabecera()
{
?>
<?php
}



/**
 * Mostramos los datos y pedimos la confirmacion de borra
 *
 * @param array $campos
 * @param string $rutaFoto
 * @param integer $cod
 * @param string $error
 * @return void
 */
function cuerpo(array $campos, string $rutaFoto, int $cod, string $error)
{
    // Caracteres que hay que convertir para que lo escrito por el usuario
    $buscar = ["&", "<", ">", '"'];
    $cambiar = ["&amp;", "&lt;", "&gt;", "&quot;"];

    if ($error !== "") {
?>
        <p class="error"><?= $error ?></p>
<?php
    }
?>
    <p>¿Seguro que quieres borrar este usuario?</p>

    <!-- Datos en solo lectura (readonly: se ven pero no se pueden escribir) -->
    <?php foreach ($campos as $etiqueta => $valor) { ?>
        <label><?= $etiqueta ?>:
            <input type="text" size="40" readonly
                   value="<?= str_replace($buscar, $cambiar, (string)$valor) ?>">
        </label><br>
    <?php } ?>

    <p>Foto:<br>
        <img src="<?= $rutaFoto ?>" alt="Foto de usuario" width="100">
    </p>

    <!-- Formulario de confirmación: al enviarlo con POST se hace el borrado.
         El cod_usuario va en la URL del action para que se conserve. -->
    <form action="borrarUsuario.php?cod_usuario=<?= $cod ?>" method="POST">
        <input type="submit" name="confirmar" value="Confirmar borrado">
    </form>

    <!-- Enlaces para cancelar -->
    <div class="acciones">
        <a href="verUsuario.php?cod_usuario=<?= $cod ?>">
            <button type="button">
                <img src="/imagenes/24x24/ver.png" alt="" width="16"> Ver Usuario
            </button>
        </a>
        <a href="index.php"><button type="button">Volver a usuarios</button></a>
    </div>
<?php
}
