<?php 
/**
 * PARA CARGAR LAS TABLAS DE ACL_ROLES Y ACL_USUARIO 
 */
include_once(dirname(__FILE__) . "/cabecera.php");

//ROLES 
$acl->anadirRole("normales", [1 => true]);
$acl->anadirRole("consultores", [1 => true, 2 => true]);
$acl->anadirRole("administradores", [1 => true, 2 => true, 3 => true]);

$codNormales = $acl->getCodRole("normales");
$codAdmin = $acl->getCodRole("administradores");
$codConsultores = $acl->getCodRole("consultores");


if ($codNormales === false || $codAdmin === false) {
    die("No se han podido crear los roles. Revisa la conexión.");
}

// USUARIOS (nombre, nick, contraseña, rol) 
$acl->anadirUsuario("Alumno", "alumno", "alumno123", $codNormales);
$acl->anadirUsuario("Profesor", "profesor", "profesor123", $codAdmin);
$acl->anadirUsuario("natalia", "nata", "natalia123", $codAdmin);
$acl->anadirUsuario("Consultor", "consultor", "consultor123", $codConsultores);

// COMPROBACIÓN 
var_dump($acl->dameRoles());
var_dump($acl->dameUsuarios());