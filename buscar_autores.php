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

        $nombre_autor = $_GET['nombre_autor'];

        $conexion = mysqli_connect($direccion_bd,$usuario_bd,$contra_bd,$nombre_bd);

        if (!$conexion) {
            die("Conexión fallida: " . mysqli_connect_error());
        } else {
            mysqli_set_charset($conexion,"utf8");
            $consulta = "SELECT * FROM autor 
            WHERE nombres LIKE '%$nombre_autor%' 
            OR apellidos LIKE '%$nombre_autor%'";
            $resultado = mysqli_query($conexion,$consulta); 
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
        <h1>Nuestros Libros</h1>
        <br>
        <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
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
    <h2>Eliminar</h2>
    <form action="baja_autor.php" method="GET">
        <label for="">ID de usuario</label>
        <input type="number" name="id">
        <button type="submit">Borrar</button>
    </form>
</body>
</html>