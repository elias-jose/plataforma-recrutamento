<?php
//Separador de cada sistema

defined("DS")
    || define("DS", DIRECTORY_SEPARATOR);

//Root path 
defined("ROOT_PATH")
    || define("ROOT_PATH", realpath(dirname(__FILE__) . DS . '..' . DS));

//Modulos
defined("CORE")
    || define("CORE", 'src/Models/');
defined("MANAGE")
    || define("MANAGE", 'src/Controllers/');
defined("SERVICES")
    || define("SERVICES", 'src/Services/');


//Add all to include_path
set_include_path(implode(
    PATH_SEPARATOR,
    array(
        realpath(ROOT_PATH . DS . CORE),
        realpath(ROOT_PATH . DS . MANAGE),
        realpath(ROOT_PATH . DS . SERVICES),
        get_include_path(),
    )
));
