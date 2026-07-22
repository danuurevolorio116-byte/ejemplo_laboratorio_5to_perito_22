<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "fresas_locas";

    $cn = mysqli_connect($host, $user, $pass, $db);

    if(!$cn){
        die("no se conecto a la base de datos");
    }

    echo("si se conecto a la base de datos");

?>