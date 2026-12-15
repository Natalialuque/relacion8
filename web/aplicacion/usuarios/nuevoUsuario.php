<?php
// Cargamos la cabecera: sesión, $bd (base de datos), $acl y $acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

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

// Para crear usuarios hacen falta los permisos 2 Y 3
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

// constantes para el tema de control de imagenes 
const CARPETA_FOTOS = "/imagenes/fotos/";  // carpeta (dentro de la raíz del proyecto)
const TAMANO_MAXIMO_FOTO = 9000000;          // 2000 mb
const EXTENSIONES_FOTO = ["jpg", "jpeg", "png", "gif"];

// Roles disponibles
$roles = $acl->dameRoles();

// Datos del formulario. 
$datos = [
    "nick"             => "",
    "nombre"           => "",
    "nif"              => "",
    "direccion"        => "",
    "poblacion"        => "",
    "provincia"        => "",
    "cp"               => "",
    "fecha_nacimiento" => "",
    "rol"              => ""
];

//mensajes de error
$errores = [];

/**
 * BOTON CREAR -->cuando pulsamos el boton crear, creamos el nuevo usuario en las tablas y lo mostramos
 */
if (isset($_POST["crear"])) {

    //Recogemos todos los datos 
    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim((string)($_POST[$campo] ?? ""));
    }
    $datos["nick"] = mb_strtolower($datos["nick"]);

    // Las contraseñas no se devuelven al formulario, por eso van aparte
    $contrasena = (string)($_POST["contrasena"] ?? "");
    $confirmar  = (string)($_POST["confirmar"] ?? "");

    
    /**
     * VALIDAMOS LOS CAMPOS ANTES DE CREARLOS 
     */

    // Nick: obligatorio, 3 a 50 caracteres , y que no exista ya
    if (!preg_match('/^[a-z0-9_]{3,50}$/', $datos["nick"]))
        $errores["nick"] = "El nick debe tener de 3 a 50 caracteres: letras, números o _.";
    elseif ($acl->existeUsuario($datos["nick"]))
        $errores["nick"] = "Ya existe un usuario con ese nick.";

    // Nombre: obligatorio, máximo 50
    if ($datos["nombre"] === "" || mb_strlen($datos["nombre"]) > 50)
        $errores["nombre"] = "El nombre es obligatorio (máximo 50 caracteres).";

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

    // Código postal: si está vacío usamos el valor por defecto 00000;
    // si se escribe, debe tener exactamente 5 números
    if ($datos["cp"] === "")
        $datos["cp"] = "00000";
    elseif (!preg_match('/^[0-9]{5}$/', $datos["cp"]))
        $errores["cp"] = "El código postal debe tener 5 números.";

    // Fecha de nacimiento: formato AAAA-MM-DD, que exista de verdad (checkdate)
    // y que no sea futura
    if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $datos["fecha_nacimiento"], $partes))
        $errores["fecha_nacimiento"] = "Indica una fecha de nacimiento válida.";
    elseif (!checkdate((int)$partes[2], (int)$partes[3], (int)$partes[1]))
        $errores["fecha_nacimiento"] = "La fecha de nacimiento no existe.";
    elseif ($datos["fecha_nacimiento"] > date("Y-m-d"))
        $errores["fecha_nacimiento"] = "La fecha de nacimiento no puede ser futura.";

    // Rol: debe ser uno de los roles que existen en la ACL
    if (!array_key_exists((int)$datos["rol"], $roles))
        $errores["rol"] = "Selecciona un rol válido.";

    // Contraseña: mínimo 6 caracteres y las dos deben coincidir
    if (mb_strlen($contrasena) < 6)
        $errores["contrasena"] = "La contraseña debe tener al menos 6 caracteres.";
    elseif ($contrasena !== $confirmar)
        $errores["confirmar"] = "Las contraseñas no coinciden.";

    // Foto (opcional). $_FILES["foto"]["error"] vale UPLOAD_ERR_NO_FILE
    // cuando no se ha elegido ningún archivo.
    $extension = "";
    $hayFoto = isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE;

    if ($hayFoto) {
        if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            $errores["foto"] = "No se ha podido subir la foto (código de error " . $_FILES["foto"]["error"] . ").";
        } elseif ($_FILES["foto"]["size"] > TAMANO_MAXIMO_FOTO) {
            $errores["foto"] = "La foto no puede superar los 500 KB.";
        } else {
            // La extensión se saca del nombre original, en minúsculas
            $extension = mb_strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
            if (!in_array($extension, EXTENSIONES_FOTO, true))
                $errores["foto"] = "La foto debe ser jpg, jpeg, png o gif.";
        }
    }

    /**
     * Si no hay errores -->
     */
    if (empty($errores)) {

        //Añadimos el usuario a la ACL (nick, nombre, contraseña y rol).
        if (!$acl->anadirUsuario($datos["nombre"], $datos["nick"], $contrasena, (int)$datos["rol"])) {
            $errores["general"] = "No se ha podido crear el usuario en la ACL.";
        } else {

            // Foto: nombre aleatorio de 20 caracteres + extensión.
            //Si no hay foto, guardamos "" y las vistas mostrarán la foto por defecto.
            $nombreFoto = "";
            if ($hayFoto) {
                $letras = "abcdefghijklmnopqrstuvwxyz0123456789";
                do {
                    $nombreFoto = "";
                    for ($i = 0; $i < 20; $i++)
                        $nombreFoto .= $letras[rand(0, strlen($letras) - 1)];
                    $nombreFoto .= "." . $extension;
                    // repetimos si ya existiera un archivo con ese nombre
                } while (file_exists(RUTABASE . CARPETA_FOTOS . $nombreFoto));

                // Movemos el archivo desde la carpeta temporal a /imagenes/fotos
                if (!move_uploaded_file($_FILES["foto"]["tmp_name"], RUTABASE . CARPETA_FOTOS . $nombreFoto)) {
                    $errores["foto"] = "No se ha podido guardar la foto en el servidor.";
                    $acl->setBorrado($acl->getCodUsuario($datos["nick"]), true); // deshacemos lo de la ACL
                }
            }

            //Insertamos en la tabla usuarios (si la foto no ha dado error)
            if (count($errores) === 0) {
                // escape_string evita la inyección SQL: todo va entre comillas simples
                $nick      = $bd->escape_string($datos["nick"]);
                $nombre    = $bd->escape_string($datos["nombre"]);
                $nif       = $bd->escape_string($datos["nif"]);
                $direccion = $bd->escape_string($datos["direccion"]);
                $poblacion = $bd->escape_string($datos["poblacion"]);
                $provincia = $bd->escape_string($datos["provincia"]);
                $cp        = $bd->escape_string($datos["cp"]);
                $fecha     = $bd->escape_string($datos["fecha_nacimiento"]);
                $foto      = $bd->escape_string($nombreFoto);

                $sql = "INSERT INTO usuarios
                            (nick, nombre, nif, direccion, poblacion, provincia, cp,
                             fecha_nacimiento, borrado, foto)
                        VALUES
                            ('$nick', '$nombre', '$nif', '$direccion', '$poblacion',
                             '$provincia', '$cp', '$fecha', 0, '$foto')";

                if ($bd->query($sql)) {
                    // Todo correcto: vamos a ver el usuario recién creado.
                    header("Location: verUsuario.php?cod_usuario=" . $bd->insert_id);
                    exit;
                }

                // Si la insercion falla, deshacemos lo anterior
                $errores["general"] = "No se ha podido guardar el usuario en la base de datos.";
                $acl->setBorrado($acl->getCodUsuario($datos["nick"]), true);
                if ($nombreFoto !== "")
                    unlink(RUTABASE . CARPETA_FOTOS . $nombreFoto);
            }
        }
    }
}

//////////////////////////////////////////////////////////////////////////////////
// Barra de ubicación: dónde estamos
$ubicacion = [
    "Inicio"        => "../../index.php",
    "Usuarios"      => "./index.php",
    "Nuevo usuario" => "./nuevoUsuario.php"
];

inicioCabecera("Nuevo usuario");
cabecera();
finCabecera();
inicioCuerpo("NUEVO USUARIO", $ubicacion);
cuerpo($datos, $errores, $roles);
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
 */
function cuerpo(array $datos, array $errores, array $roles)
{
    // Caracteres que hay que convertir para que lo escrito por el usuario
    // no rompa el HTML dentro de value="..."
    $buscar = ["&", "<", ">", '"'];
    $cambiar = ["&amp;", "&lt;", "&gt;", "&quot;"];

    // Campos de texto: nombre del campo => [etiqueta, longitud máxima]
    $camposTexto = [
        "nick"      => ["Nick", 50],
        "nombre"    => ["Nombre", 50],
        "nif"       => ["NIF", 10],
        "direccion" => ["Dirección", 50],
        "poblacion" => ["Población", 30],
        "provincia" => ["Provincia", 30],
        "cp"        => ["Código postal", 5]
    ];

    // Si hay un error general (ACL o BD), lo mostramos arriba
    if (isset($errores["general"])) {
?>
        <p class="error"><?= $errores["general"] ?></p>
<?php
    }
?>
    <!-- enctype multipart/form-data es OBLIGATORIO para poder subir archivos -->
    <form action="nuevoUsuario.php" method="POST" enctype="multipart/form-data">

        <?php foreach ($camposTexto as $campo => $definicion) { ?>
            <label><?= $definicion[0] ?>:
                <input type="text" name="<?= $campo ?>" maxlength="<?= $definicion[1] ?>"
                       value="<?= str_replace($buscar, $cambiar, $datos[$campo]) ?>">
            </label>
            <?php if (isset($errores[$campo])) { ?>
                <span class="error"><?= $errores[$campo] ?></span>
            <?php } ?>
            <br>
        <?php } ?>

        <label>Fecha de nacimiento:
            <input type="date" name="fecha_nacimiento"
                   value="<?= str_replace($buscar, $cambiar, $datos["fecha_nacimiento"]) ?>">
        </label>
        <?php if (isset($errores["fecha_nacimiento"])) { ?>
            <span class="error"><?= $errores["fecha_nacimiento"] ?></span>
        <?php } ?>
        <br>

        <!-- Select con los roles. Marcamos con selected el que estaba elegido -->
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
        <br>

        <!-- Las contraseñas nunca se vuelven a mostrar, por eso no llevan value -->
        <label>Contraseña:
            <input type="password" name="contrasena">
        </label>
        <?php if (isset($errores["contrasena"])) { ?>
            <span class="error"><?= $errores["contrasena"] ?></span>
        <?php } ?>
        <br>

        <label>Confirmar contraseña:
            <input type="password" name="confirmar">
        </label>
        <?php if (isset($errores["confirmar"])) { ?>
            <span class="error"><?= $errores["confirmar"] ?></span>
        <?php } ?>
        <br>

        <!-- MAX_FILE_SIZE debe ir justo antes del campo de tipo file -->
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= TAMANO_MAXIMO_FOTO ?>">
        <label>Foto (opcional):
            <input type="file" name="foto">
        </label>
        <?php if (isset($errores["foto"])) { ?>
            <span class="error"><?= $errores["foto"] ?></span>
        <?php } ?>
        <br><br>

        <input type="submit" name="crear" value="Crear usuario">
    </form>

    <!-- Enlace para cancelar y volver al listado -->
    <div class="acciones">
        <a href="index.php"><button type="button">Volver a usuarios</button></a>
    </div>
<?php
}