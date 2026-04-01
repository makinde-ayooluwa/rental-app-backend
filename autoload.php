<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: *");
header("Content-type: application/json");

include "db.php";
spl_autoload_register('autoload');

function autoload($classname){
    $path = "classes/";
    $extention = ".class.php";
    $fullpath = $path . $classname . $extention;
    if(file_exists($fullpath)){
        include $fullpath;
    }
}