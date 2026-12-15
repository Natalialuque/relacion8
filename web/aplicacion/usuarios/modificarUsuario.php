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

// Para modificar hacen falta los permisos 2 Y 3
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

// Constantes con las rutas y las reglas de la foto
const CARPETA_FOTOS = "/imagenes/fotos/";       
const FOTO_DEFECTO = "/imagenes/defecto.png";   
const TAMANO_MAXIMO_FOTO = 2000000;             // 2 MB
const EXTENSIONES_FOTO = ["jpg", "jpeg", "png", "gif"];

// El codigo llega por la URL: modificarUsuario.php?cod_usuario=3
$cod = intval($_GET["cod_usuario"] ?? 0);

// Buscamos el usuario en la tabla usuarios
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

//Buscamos el usuario que llega en la acl y si no existe da error 
$codAcl = $acl->getCodUsuario($usuario["nick"]);

if ($codAcl === false) {
    paginaError("El usuario no existe en la ACL");
    exit;
}

// Roles disponibles para el select: [codigo => nombre]
$roles = $acl->dameRoles();

/**
 * DATOS A MOSTRAR EN EL FORMULARIO
 */

// La fecha está en la BD como 2000-12-31 y se muestra como 31/12/2000
$fechaMostrar = "";
$objetoFecha = DateTime::createFromFormat("Y-m-d", (string)$usuario["fecha_nacimiento"]);
if ($objetoFecha)
    $fechaMostrar = $objetoFecha->format("d/m/Y");

// Al entrar por primera vez son los datos de la base de datos.
$datos = [
    "nombre"           => (string)$usuario["nombre"],
    "nif"              => (string)$usuario["nif"],
    "direccion"        => (string)$usuario["direccion"],
    "poblacion"        => (string)$usuario["poblacion"],
    "provincia"        => (string)$usuario["provincia"],
    "cp"               => (string)$usuario["cp"],
    "fecha_nacimiento" => $fechaMostrar,
    "rol"              => (string)$acl->getUsuarioRole($codAcl)   // el rol está en la ACL
];

// Mensajes de error
$errores = [];

/**
 * BOTON MODIFICAR --> Cuando pulsamos el boton confirmar, hacemos la modificacion del usuario
 */
if (isset($_POST["modificar"])) {

    
    //Primero recogemos los datos 
    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim((string)($_POST[$campo] ?? ""));
    }

    // Las contraseñas no se devuelven al formulario, por eso van aparte
    $contrasena = (string)($_POST["contrasena"] ?? "");
    $confirmar  = (string)($_POST["confirmar"] ?? "");

    /**
     * VALIDAMOS LOS CAMPOS QUE SEAN CORRECTOS ANTES DE MODIFICARLOS 
     */
    
    // Nombre: obligatorio, máximo 50
    if ($datos["nombre"] === "" || mb_strlen($datos["nombre"]) > 50)
        $errores["nombre"] = "El nombre es obligatorio (máximo 50 caracteres).";

    // Contraseña: OPCIONAL. Si las dos están vacías, no se cambia.
    // Si se escribe alguna, mínimo 6 caracteres y deben coincidir.
    if ($contrasena !== "" || $confirmar !== "") {
        if (mb_strlen($contrasena) < 6)
            $errores["contrasena"] = "La contraseña debe tener al menos 6 caracteres.";
        elseif ($contrasena !== $confirmar)
            $errores["confirmar"] = "Las contraseñas no coinciden.";
    }

    // NIF: opcional, pero si se escribe debe ser 8 números y una letra
    if ($datos["nif"] !== "" && !preg_match('/^[0-9]{8}[A-Za-z]$/', $datos["nif"]))
        $errores["nif"] = "El NIF debe tener 8 números y una letra.";

    // Dirección: opcional, máximo 50
    if (mb_strlen($datos["direccion"]) > 50)
        $errores["direccion"] = "La dirección admite como máximo 50 caracteres.";

    // Población y provincia: opcionales, máximo 30
    if (mb_strlen($datos["poblacion"]) > 30)
        $errores["poblacion"] = "La población admite como máximo 30 caracteres.";
    if (mb_strlen($datos["provincia"]) > 30)
        $errores["provincia"] = "La provincia admite como máximo 30 caracteres.";

    // Código postal: si está vacío usamos 00000; si se escribe, 5 números
    if ($datos["cp"] === "")
        $datos["cp"] = "00000";
    elseif (!preg_match('/^[0-9]{5}$/', $datos["cp"]))
        $errores["cp"] = "El código postal debe tener 5 números.";

    // Fecha de nacimiento: se escribe como dd/mm/aaaa. Debe existir y no ser futura.
    $fechaBD = "";
    if (!preg_match('/^([0-9]{2})\/([0-9]{2})\/([0-9]{4})$/', $datos["fecha_nacimiento"], $partes)) {
        $errores["fecha_nacimiento"] = "Escribe la fecha con el formato dd/mm/aaaa.";
    } elseif (!checkdate((int)$partes[2], (int)$partes[1], (int)$partes[3])) {
        $errores["fecha_nacimiento"] = "La fecha de nacimiento no existe.";
    } else {
        // La pasamos al formato de la BD: aaaa-mm-dd
        $fechaBD = $partes[3] . "-" . $partes[2] . "-" . $partes[1];
        if ($fechaBD > date("Y-m-d"))
            $errores["fecha_nacimiento"] = "La fecha de nacimiento no puede ser futura.";
    }

    // Rol: debe ser uno de los roles que existen en la ACL
    if ($datos["rol"] === "" || !array_key_exists((int)$datos["rol"], $roles))
        $errores["rol"] = "Selecciona un rol válido.";

    // Foto (opcional). Si no se elige archivo, el error vale UPLOAD_ERR_NO_FILE
    // y se queda la foto que ya tenía.
    $extension = "";
    $hayFoto = isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE;

    if ($hayFoto) {
        if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            $errores["foto"] = "No se ha podido subir la foto (código de error " . $_FILES["foto"]["error"] . ").";
        } elseif ($_FILES["foto"]["size"] > TAMANO_MAXIMO_FOTO) {
            $errores["foto"] = "La foto no puede superar los 2 MB.";
        } else {
            // La extensión se saca del nombre original, en minúsculas
            $extension = mb_strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            if (!in_array($extension, EXTENSIONES_FOTO, true))
                $errores["foto"] = "La foto debe ser jpg, jpeg, png o gif.";
        }
    }

    /**
     * Si no tenemos errores, guardamos todo
     */
    if (empty($errores)) {

        //Foto: por defecto se queda la que tenía
        $fotoFinal = (string)$usuario["foto"];
        $fotoNueva = "";

        if ($hayFoto) {
            // Nombre aleatorio de 20 caracteres + extensión
            $letras = "abcdefghijklmnopqrstuvwxyz0123456789";
            do {
                $fotoNueva = "";
                for ($i = 0; $i < 20; $i++)
                    $fotoNueva .= $letras[rand(0, strlen($letras) - 1)];
                $fotoNueva .= "." . $extension;
                // repetimos si ya existiera un archivo con ese nombre
            } while (file_exists(RUTABASE . CARPETA_FOTOS . $fotoNueva));

            // Movemos el archivo desde la carpeta temporal a /imagenes/fotos
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], RUTABASE . CARPETA_FOTOS . $fotoNueva))
                $fotoFinal = $fotoNueva;
            else
                $errores["foto"] = "No se ha podido guardar la foto en el servidor.";
        }

        //Actualizamos la tabla usuarios (solo si la foto no ha dado error)
        if (count($errores) === 0) {
            // escape_string evita la inyección SQL: todo va entre comillas simples
            $nombre    = $bd->escape_string($datos["nombre"]);
            $nif       = $bd->escape_string($datos["nif"]);
            $direccion = $bd->escape_string($datos["direccion"]);
            $poblacion = $bd->escape_string($datos["poblacion"]);
            $provincia = $bd->escape_string($datos["provincia"]);
            $cp        = $bd->escape_string($datos["cp"]);
            $fecha     = $bd->escape_string($fechaBD);
            $foto      = $bd->escape_string($fotoFinal);

            // El nick NO se toca: no se puede modificar
            $sql = "UPDATE usuarios SET
                        nombre = '$nombre',
                        nif = '$nif',
                        direccion = '$direccion',
                        poblacion = '$poblacion',
                        provincia = '$provincia',
                        cp = '$cp',
                        fecha_nacimiento = '$fecha',
                        foto = '$foto'
                    WHERE cod_usuario = $cod";

            if ($bd->query($sql)) {

                //Mantenemos la ACL coherente: mismo nombre y el rol elegido
                $acl->setNombre($codAcl, $datos["nombre"]);
                $acl->setUsuarioRole($codAcl, (int)$datos["rol"]);

                // La contraseña solo se cambia si se ha escrito una nueva
                if ($contrasena !== "")
                    $acl->setContrasenia($codAcl, $contrasena);

                // Si se subió foto nueva, borramos la antigua del servidor
                if ($fotoNueva !== "" && $usuario["foto"] !== "") {
                    $fotoAntigua = RUTABASE . CARPETA_FOTOS . basename($usuario["foto"]);
                    if (file_exists($fotoAntigua))
                        unlink($fotoAntigua);
                }

                // Todo correcto: vamos a ver el usuario modificado
                header("Location: verUsuario.php?cod_usuario=" . $cod);
                exit;
            }

            // Si la actualización falla, borramos la foto nueva que acabamos de subir
            $errores["general"] = "No se ha podido modificar el usuario en la base de datos.";
            if ($fotoNueva !== "")
                unlink(RUTABASE . CARPETA_FOTOS . $fotoNueva);
        }
    }
}

//FOTO QUE SE MUESTRA: la actual (la de la BD) o la de por defecto
$nombreFoto = basename((string)$usuario["foto"]);
if ($nombreFoto !== "" && file_exists(RUTABASE . CARPETA_FOTOS . $nombreFoto))
    $rutaFoto = CARPETA_FOTOS . rawurlencode($nombreFoto);
else
    $rutaFoto = FOTO_DEFECTO;

//////////////////////////////////////////////////////////////////////////////////
// Barra de ubicación: dónde estamos
$ubicacion = [
    "Inicio"            => "../../index.php",
    "Usuarios"          => "./index.php",
    "Modificar usuario" => "./modificarUsuario.php?cod_usuario=$cod"
];

inicioCabecera("Modificar usuario");
cabecera();
finCabecera();
inicioCuerpo("MODIFICAR USUARIO", $ubicacion);
cuerpo($datos, $errores, $roles, $rutaFoto, $cod);
finCuerpo();
//////////////////////////////////////////////////////////////////////////////////

// Estilos propios de esta página
function cabecera()
{
?>
<?php
}

/**
 * VISTA: dibuja el formulario
 *
 * @param array 
 * @param array  
 * @param array  
 * @param string 
 * @param int    
 */
function cuerpo(array $datos, array $errores, array $roles, string $rutaFoto, int $cod)
{
    // Caracteres que hay que convertir para que lo escrito por el usuario
    // no rompa el HTML dentro de value="..."
    $buscar = ["&", "<", ">", '"'];
    $cambiar = ["&amp;", "&lt;", "&gt;", "&quot;"];

    // Si hay un error general (BD), lo mostramos arriba
    if (isset($errores["general"])) {
?>
        <p class="error"><?= $errores["general"] ?></p>
<?php
    }
?>
    <!-- fORMULARIO A MODIFICAR -->
    <form action="modificarUsuario.php?cod_usuario=<?= $cod ?>" method="POST" enctype="multipart/form-data">

        <label>Nombre:
            <input type="text" name="nombre" maxlength="50" size="50"
                   value="<?= str_replace($buscar, $cambiar, $datos["nombre"]) ?>">
        </label>
        <?php if (isset($errores["nombre"])) { ?>
            <span class="error"><?= $errores["nombre"] ?></span>
        <?php } ?>
        <br>

        <!-- Las contraseñas nunca se vuelven a mostrar, por eso no llevan value -->
        <label>Contraseña:
            <input type="password" name="contrasena">
        </label>
        (En blanco si no se quiere cambiar)
        <?php if (isset($errores["contrasena"])) { ?>
            <span class="error"><?= $errores["contrasena"] ?></span>
        <?php } ?>
        <br>

        <label>Repetir Contraseña:
            <input type="password" name="confirmar">
        </label>
        <?php if (isset($errores["confirmar"])) { ?>
            <span class="error"><?= $errores["confirmar"] ?></span>
        <?php } ?>
        <br>

        <label>Nif:
            <input type="text" name="nif" maxlength="10"
                   value="<?= str_replace($buscar, $cambiar, $datos["nif"]) ?>">
        </label>
        <?php if (isset($errores["nif"])) { ?>
            <span class="error"><?= $errores["nif"] ?></span>
        <?php } ?>
        <br>

        <label>Dirección:
            <input type="text" name="direccion" maxlength="50" size="50"
                   value="<?= str_replace($buscar, $cambiar, $datos["direccion"]) ?>">
        </label>
        <?php if (isset($errores["direccion"])) { ?>
            <span class="error"><?= $errores["direccion"] ?></span>
        <?php } ?>
        <br>

        <label>Población:
            <input type="text" name="poblacion" maxlength="30"
                   value="<?= str_replace($buscar, $cambiar, $datos["poblacion"]) ?>">
        </label>
        <?php if (isset($errores["poblacion"])) { ?>
            <span class="error"><?= $errores["poblacion"] ?></span>
        <?php } ?>
        <br>

        <label>Provincia:
            <input type="text" name="provincia" maxlength="30"
                   value="<?= str_replace($buscar, $cambiar, $datos["provincia"]) ?>">
        </label>
        <?php if (isset($errores["provincia"])) { ?>
            <span class="error"><?= $errores["provincia"] ?></span>
        <?php } ?>
        <br>

        <label>Código postal:
            <input type="text" name="cp" maxlength="5" size="5"
                   value="<?= str_replace($buscar, $cambiar, $datos["cp"]) ?>">
        </label>
        <?php if (isset($errores["cp"])) { ?>
            <span class="error"><?= $errores["cp"] ?></span>
        <?php } ?>
        <br>

        <!-- Fecha como texto, en formato dd/mm/aaaa -->
        <label>Fecha Nacimiento:
            <input type="text" name="fecha_nacimiento" maxlength="10" size="10"
                   value="<?= str_replace($buscar, $cambiar, $datos["fecha_nacimiento"]) ?>">
        </label>
        (formato dd/mm/aaaa)
        <?php if (isset($errores["fecha_nacimiento"])) { ?>
            <span class="error"><?= $errores["fecha_nacimiento"] ?></span>
        <?php } ?>
        <br>

        <!-- Select con los roles. Marcamos con selected el que tenía o el que eligió -->
        <label>Rol:
            <select name="rol">
                <option value="">-- Selecciona un rol --</option>
                <?php foreach ($roles as $codigo => $nombre) { ?>
                    <option value="<?= $codigo ?>"
                        <?= (string)$codigo === $datos["rol"] ? "selected" : "" ?>>
                        <?= str_replace($buscar, $cambiar, $nombre) ?>
                    </option>
                <?php } ?>
            </select>
        </label>
        <?php if (isset($errores["rol"])) { ?>
            <span class="error"><?= $errores["rol"] ?></span>
        <?php } ?>
        <br><br>

        <!-- Foto actual -->
        Foto:<br>
        <img src="<?= $rutaFoto ?>" alt="Foto de usuario" width="100">
        <br>

        <!-- MAX_FILE_SIZE debe ir justo antes del campo de tipo file -->
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAMANO_MAXIMO_FOTO ?>">
        <input type="file" name="foto">
        <?php if (isset($errores["foto"])) { ?>
            <span class="error"><?= $errores["foto"] ?></span>
        <?php } ?>
        <br><br>

        <input type="submit" name="modificar" value="Modificar">
    </form>

    <!-- Botones para cancelar: ver la ficha del usuario o volver al listado -->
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