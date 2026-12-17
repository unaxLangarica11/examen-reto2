<?php

$c = mysqli_connect(
    getenv('DB_HOST'),
    getenv('DB_USER'),
    getenv('DB_PASSWORD'),
    getenv('DB_NAME')
);

if ($c) {
    echo "Conexion correcta";
} else {
    echo "Error: " . mysqli_connect_error();
}

echo "Unax Gonzalez de Langarica";

?>
