<?php 
$c = mysqli_connect(getenv('DB_HOST'),getenv('DB_NAME'),getenv('PASSWORD').getenv('DB_USER'));
echo $c ? "Conexion correcta" : "Error" . "mysqli_connect_error" ;
echo "Unax Gonzalez de Langarica";

