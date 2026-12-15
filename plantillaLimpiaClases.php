<?php
include_once(RUTABASE."/scripts/librerias/validacion.php");

class MuebleBase{
    
    /**
     * VARIABLES
     */
    


   /**
    * __CONSTRUCT --> Pasamos todos los valores teniendo en cuenta que devolveremos errores si algo no funciona y que usaremos los metodos set para asignar los valores
    *
    */
    public function __construct(){
        
    }

    /**
     * 
     * METODOS GETTER´S Y SETER'S 
     * En los setter vamos a realizar las verificaciones de los campos porque nos lo pide el ejercicio 
     * 
     */




    /**
    * METODOS DE LA CLASE --> 
    */
    
    
    

    /**
     * SOBRECARGA DINAMICA --> La desahibilitamos
      * @return void
     * @return mixed
     * @return bool
     * @return void
     */
    public function __set(string $name, mixed $value): void{
        throw new Exception("No existe la propiedad $name");
    }

    public function __get(string $name): mixed{
        throw new Exception("No existe la propiedad $name");
    }

    public function __isset(string $name): bool{
        return false;
    }

    public function __unset(string $name): void{
        throw new Exception("No existe la propiedad $name");
    }

    
   
    /**
     * METODO MAGICO _TOSTRING --> Método que al convertir la instancia en cadena nos devuelve 'MUEBLE de clase
     * XXX con nombre XXX, fabricante XXX, fabricado en XXX a partir del año 999,
     * vendido desde 99/99/9999 hasta 99/99/9999, precio 9999' + añadidmos lo de caracteristicas 
     * 
     * Añadimos que muestre la descripcion del material 
     *
     * @return string
     */
    public function __toString(): string{
        
        return "";
    }
}