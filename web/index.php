<?php
include_once(dirname(__FILE__) . "/cabecera.php");
require_once(dirname(__FILE__) . "/aplicacion/config/acceso_bd.php");



// $bd = new ACLBD($servidor,$usuario,$contrasenias,$basedatos);
// var_dump($acl->dameRoles());
// var_dump(get_class($acl));

// var_dump($acl->esValido("alumno", "alumno123"));   // true
// var_dump($acl->esValido("alumno", "mal"));         // false

// $cod = $acl->getCodUsuario("profesor");
// var_dump($acl->getPermisos($cod));    

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("RELACION 8");
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista cabecera donde podemos ver otros enlaces 
function cabecera() 
{
    /** */
}

//vista
function cuerpo()
{
?>
  
     
    
<?php
}
