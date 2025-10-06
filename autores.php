<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <?php
        $direccion_bd = "localhost";
        $nombre_bd = "biblioteca";
        $usuario_bd = "root";
        $contra_bd = "";

        $conexion = mysqli_connect($direccion_bd,$usuario_bd,$contra_bd,$nombre_bd);

        if (!$conexion) {
            die("Conexión fallida: " . mysqli_connect_error());
        } else {
            mysqli_set_charset($conexion,"utf8");
            $consulta = "SELECT * FROM autor WHERE baja_logica=0";
            $resultado = mysqli_query($conexion,$consulta); //se crea un resultset     
        }
        
        mysqli_close($conexion);

    ?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="./">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./libros.php">Libros</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Géneros</a>
        </li>
    </ul>
    <form action="buscar_autores.php" method="GET" class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Buscar Autores" aria-label="Search" name="nombre_autor">
            <button class="btn btn-primary" type="submit">Buscar</button>
    </form>
</nav>

    <div class="container-xl">      
        <h1>Nuestros Autores</h1>
        <br>
        <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombres</th>
                <th>Apellido</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while($fila = mysqli_fetch_row($resultado)){
            ?>
            <tr>
                <td><?php echo $fila[0]; ?></td>
                <td><?php echo $fila[1]; ?></td>
                <td><?php echo $fila[2]; ?></td>
            <?php } ?>
            </tr>
        </tbody>
        </table>

    </div>

    <div class="container-xl">
        <form action="alta_autores.php" method="GET">
            <label for="">Nombre autor</label>
            <input type="text" name="nombre">
            <label for="">Apellido autor</label>
            <input type="text" name="apellido">
            <button type="submit">Crear Autor</button>
        </form>
    </div>
</body>
</html>