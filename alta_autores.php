<?php
    $nombre = $_GET['nombre'];
    $apellido = $_GET['apellido'];

    echo "Nombre: ".$nombre." Apellido: ".$apellido;

    $conexion = mysqli_connect("127.0.0.1","root","","biblioteca");

    $consulta = "INSERT INTO autor (`id_autor`, `nombres`, `apellidos`, `baja_logica`) VALUES ('','$nombre','$apellido','0')";
    mysqli_query($conexion,$consulta);

    mysqli_close($conexion);
?>