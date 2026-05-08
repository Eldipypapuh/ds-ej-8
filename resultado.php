<?php

$nombreguardado =  "Juan";
$edadguardada =  "35";


$nombre = $_GET ['nombre'];
$edad = $_GET ['edad'];


if ($nombre == $nombreguardado && $edad == $edadguardada){

 echo "acceso permitido";
}
    
else {echo "acceso denegado";
}
