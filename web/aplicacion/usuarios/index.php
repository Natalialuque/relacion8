<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
/** @var mysqli $bd */
/** @var Acceso $acceso */

//controlador
//dibuja la plantilla de la vista
//barra de ubicacion logica que nos indica donde estamos
$ubicacion = [
    "pagina principal" => "../../index.php",
    "Tabla Usuarios" => "./index.php"

];

/**
 * CREO AQUI UNA SERIE DE CONSTANTES PARA PODER CREAR ICONOS CON IMAGENES 
 */

// URL de la carpeta de fotos y foto por defecto 
const URL_FOTOS = "/imagenes/fotos/";
const FOTO_DEFECTO = "/imagenes/defecto.png";

// Iconos de las operaciones 
const ICONO_VER = "/imagenes/24x24/ver.png";
const ICONO_MODIFICAR = "/imagenes/24x24/modificar.png";
const ICONO_BORRAR = "/imagenes/24x24/borrar.png";
const ICONO_ANADIR = "/imagenes/24x24/nuevo.png";

// Campos por los que se permite ordenar

const CAMPOS_ORDEN = [
    "nick"             => "nick",
    "nombre"           => "nombre",
    "fecha_nacimiento" => "fecha_nacimiento",
    "provincia"        => "provincia"
];



/**
 * RECOGIDA DE FILTROS Y ORDENACIÓN
 * 
 */
$filtros = [
    "nick"      => trim($_GET["nick"] ?? ""),
    "provincia" => trim($_GET["provincia"] ?? ""),
    "borrado"   => $_GET["borrado"] ?? "todos",   
    "orden"     => $_GET["orden"] ?? "nick",
    "sentido"   => $_GET["sentido"] ?? "asc"      
];

// Validamos los valores que van a decidir el SQL 
if (!in_array($filtros["borrado"], ["todos", "si", "no"], true))
    $filtros["borrado"] = "todos";
if (!array_key_exists($filtros["orden"], CAMPOS_ORDEN))
    $filtros["orden"] = "nick";
if (!in_array($filtros["sentido"], ["asc", "desc"], true))
    $filtros["sentido"] = "asc";


/**
 * DEFINIMOS LA TABLA MEDIEANTES ARRAY PARA UNA FACILIDAD DE MODIFICACION
 */
$tabla = [
    "columnas" => [
        [
            "titulo" => "Nick",
            "campo" => "nick",
            "tipo" => "texto"
        ],
        [
            "titulo" => "Nombre",
            "campo" => "nombre",
            "tipo" => "texto"
        ],
        [
            "titulo" => "Fecha Nac.",
            "campo" => "fecha_nacimiento",
            "tipo" => "fecha"
        ],
        [
            "titulo" => "Provincia",
            "campo" => "provincia",
            "tipo" => "texto"
        ],
        [
            "titulo" => "Borrado",
            "campo" => "borrado",
            "tipo" => "booleano"
        ],
        [
            "titulo" => "Foto",
            "campo" => "foto",
            "tipo" => "foto"
        ],
        [
            "titulo" => "Operaciones",
            "campo" => "",
            "tipo" => "operaciones"
        ]
    ],
    "filas"       => obtenerUsuarios($bd, $filtros), //metodo que nos permite obtener los usuarios de la base de datos  
    "puedeEditar" => $acceso->puedePermiso(3)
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
if (!$acceso->puedePermiso(2)) {
    paginaError("No tienes permiso para acceder a esta página");
    exit;
}

//cerramos sesion y redirigimos al index 
if (isset($_POST["cerrarSesion"])) {
    $acceso->quitarRegistroUsuario();
    header("Location: /index.php");
    exit;
};


//////////////////////////////////////////////////////////////////////////////////
inicioCabecera("RELACION 8-9");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION-RELACION 8/9", $ubicacion);
cuerpo($filtros, $tabla); //llamo a la vista
finCuerpo();
////////////////////////////////////////////////////////////////////////////

//PINTAMOS LAS CELDAS CON BORDES
function cabecera()
{
?>
<?php
}
/**
 *VISTA 
 * @param array $filtros
 * @param array $tabla
 * @return void
 */
function cuerpo(array $filtros, array $tabla)
{
    tablaFiltrados($filtros); // formulario de filtros y 
    echo ("<br>");
    echo ("<br>");

    tablaCompleta($tabla);    // listado de usuarios

    // El botón de añadir solo se muestra con permiso 3
    if ($tabla["puedeEditar"]) {
    ?>
        <p>
            <a href="nuevoUsuario.php">
                <button type="button">
                    <img src="<?= ICONO_ANADIR ?>" alt="" width="16"> Añadir Usuario
                </button>
            </a>
        </p>
    <?php
    }
}



/**
 *FUNCION TABLA FILTRADO --> Dibuja el formulario de filtrado y ordenación.
 *                          Se envía por GET y conserva los valores que el usuario eligió.
 *
 * @param array $filtros valores actuales de los filtros
 */
function tablaFiltrados(array $filtros)
{
    // Opciones del select de ordenación: valor => texto visible
    $opcionesOrden = [
        "nick"             => "Nick",
        "nombre"           => "Nombre",
        "fecha_nacimiento" => "Fecha de nacimiento",
        "provincia"        => "Provincia"
    ];
    // Opciones del select de borrado
    $opcionesBorrado = ["todos" => "Todos", "si" => "Sí", "no" => "No"];
    // Opciones del sentido de ordenación
    $opcionesSentido = ["asc" => "Ascendente", "desc" => "Descendente"];
    ?>
    <form action="index.php" method="GET">
        <fieldset>
            <legend>Filtrado de Usuarios</legend>

            <label>Nick:
                <input type="text" name="nick" maxlength="50"
                    value="<?= str_replace('"', '&quot;', $filtros["nick"]) ?>">
            </label><br>

            <label>Provincia:
                <input type="text" name="provincia" maxlength="30"
                    value="<?= str_replace('"', '&quot;', $filtros["provincia"]) ?>">
            </label><br>

            <label>Borrado:
                <select name="borrado">
                    <?php foreach ($opcionesBorrado as $valor => $texto) { ?>
                        <option value="<?= $valor ?>"
                            <?= $filtros["borrado"] === $valor ? "selected" : "" ?>>
                            <?= $texto ?>
                        </option>
                    <?php } ?>
                </select>
            </label><br>

            <label>Ordenar por:
                <select name="orden">
                    <?php foreach ($opcionesOrden as $valor => $texto) { ?>
                        <option value="<?= $valor ?>"
                            <?= $filtros["orden"] === $valor ? "selected" : "" ?>>
                            <?= $texto ?>
                        </option>
                    <?php } ?>
                </select>
                <select name="sentido">
                    <?php foreach ($opcionesSentido as $valor => $texto) { ?>
                        <option value="<?= $valor ?>"
                            <?= $filtros["sentido"] === $valor ? "selected" : "" ?>>
                            <?= $texto ?>
                        </option>
                    <?php } ?>
                </select>
            </label><br><br>

            <input type="submit" value="Filtrar">
            <a href="index.php">Quitar filtros</a>
        </fieldset>
    </form>
<?php
}


/**
 *
 * FUNCION PINTAR TABLA COMPLETA --> va moviendose entre los arrays de columnas y filas para ir añadiendo los usuarios
 * 
 * @param array $tabla
 * @return void
 */
function tablaCompleta(array $tabla)
{
?>
    <table class="tablaUsuarios">
        <thead>
            <tr>
                <?php foreach ($tabla["columnas"] as $columna) { ?>
                    <th><?= $columna["titulo"] ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php if (count($tabla["filas"]) === 0) { ?>
                <tr>
                    <td colspan="<?= count($tabla["columnas"]) ?>">
                        No hay usuarios que cumplan los filtros.
                    </td>
                </tr>
            <?php } ?>

            <?php foreach ($tabla["filas"] as $fila) { ?>
                <tr>
                    <?php foreach ($tabla["columnas"] as $columna) { ?>
                        <td><?= celda($columna, $fila, $tabla["puedeEditar"]) ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php
}


/**
 * FUNCION OBTENER USUARIOS --> se encarga de buscar los usuarios de la base de datos para poder rellenarlos en la tabla 
 *
 * @param mysqli $bd
 * @param array $filtros
 * @return array
 */
function obtenerUsuarios(mysqli $bd, array $filtros): array
{
    // escapamos lo que escribe el usuario (evita inyección SQL)
    $nick = $bd->escape_string($filtros["nick"]);
    $provincia = $bd->escape_string($filtros["provincia"]);

    // si el filtro está vacío, LIKE '%%' coincide con cualquier texto
    $sql = "SELECT cod_usuario, nick, nombre, fecha_nacimiento, provincia, borrado, foto
            FROM usuarios
            WHERE nick LIKE '%$nick%' AND provincia LIKE '%$provincia%'";

    if ($filtros["borrado"] === "si")
        $sql .= " AND borrado = 1";
    elseif ($filtros["borrado"] === "no")
        $sql .= " AND borrado = 0";

    // orden y sentido ya se han validado en el controlador
    $sql .= " ORDER BY " . CAMPOS_ORDEN[$filtros["orden"]] . " " . $filtros["sentido"];

    $resultado = $bd->query($sql);

    // comprobamos que la consulta ha ido bien 
    if (!$resultado)
        return [];

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

/**
 * FUNCION CELDA --> va añadiendo los datos a las celdas sacados de la bd
 *
 * @param array $columna
 * @param array $fila
 * @param boolean $puedeEditar
 * @return string
 */
function celda(array $columna, array $fila, bool $puedeEditar): string
{
    $valor = $fila[$columna["campo"]] ?? "";

    // match compara con === y devuelve el resultado de la rama que coincide
    return match ($columna["tipo"]) {
        "texto"       => strip_tags((string)$valor),
        "fecha"       => formatearFecha($valor),
        "booleano"    => $valor ? "Sí" : "No",
        "foto"        => celdaFoto((string)$valor),
        "operaciones" => celdaOperaciones((int)$fila["cod_usuario"], (bool)$fila["borrado"], $puedeEditar),
        default       => ""
    };
}


/**
 * FORMATEO FECHA --> convierte la fecha de la base de datos (Y-m-d) al formato d/m/Y
 *
 * @param string|null $fecha
 * @return string
 */
function formatearFecha(?string $fecha): string
{
    if ($fecha === null || $fecha === "")
        return "";
    $objeto = DateTime::createFromFormat("Y-m-d", $fecha);
    return $objeto ? $objeto->format("d/m/Y") : "";
}


/**
 * CELDA FOTO --> se encarga de mostrar la ruta de las imagenes que le correspondan 
 *                 si no tiene foto o no existe en el server se asigna la de por defecto
 *
 * @param string $foto
 * @return string
 */
function celdaFoto(string $foto): string
{
    // solo dejamos los caracteres válidos en un nombre de archivo
    $foto = preg_replace('/[^A-Za-z0-9._-]/', '', $foto);

    if ($foto !== "" && file_exists(RUTABASE . URL_FOTOS . $foto))
        $ruta = URL_FOTOS . $foto;   // la foto del usuario: /imagenes/fotos/nombre.png
    else
        $ruta = FOTO_DEFECTO;        // la de por defecto: /imagenes/defecto.png

    return '<img src="' . $ruta . '" alt="Foto de usuario" width="100">';
}


/**
 * CELDA OPERACIONES --> se encarga de cargar en la ultima celda las 3 operaciones de ver,modificar y borra
 *                      teniendo en cuenta los permisos que tienen que tener cada una
 *
 * @param integer $cod
 * @param boolean $borrado
 * @param boolean $puedeEditar
 * @return string
 */
function celdaOperaciones(int $cod, bool $borrado, bool $puedeEditar): string
{
    $ultimaCelda = '<a href="verUsuario.php?cod_usuario=' . $cod . '">'
        . '<img src="' . ICONO_VER . '" alt="Ver" title="Ver" width="20"></a> ';

    if ($puedeEditar) {
        $ultimaCelda .= '<a href="modificarUsuario.php?cod_usuario=' . $cod . '">'
            . '<img src="' . ICONO_MODIFICAR . '" alt="Modificar" title="Modificar" width="20"></a> ';

        if (!$borrado) {
            $ultimaCelda .= '<a href="borrarUsuario.php?cod_usuario=' . $cod . '">'
                . '<img src="' . ICONO_BORRAR . '" alt="Borrar" title="Borrar" width="20"></a>';
        }
    }
    return $ultimaCelda;
}
