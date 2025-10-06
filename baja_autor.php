<?php
    $id = $_GET['id'];
    $direccion_bd = "localhost";
    $nombre_bd = "biblioteca";
    $usuario_bd = "root";
    $contra_bd = "";

    $conexion = mysqli_connect($direccion_bd,$usuario_bd,$contra_bd,$nombre_bd);

    $consulta = "DELETE FROM `autor` WHERE `id_autor`='$id'";
    mysqli_query($conexion, $consulta);

    mysqli_close($conexion);
?>