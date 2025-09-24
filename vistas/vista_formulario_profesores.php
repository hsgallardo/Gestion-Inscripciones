
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Profesores</title>
    <link rel="stylesheet" href="./assets/estilo.css">

</head>
<body>

    <?php if (isset($mensaje) && $mensaje != ""): ?>
        <p style="color:red;"><?php echo $mensaje; ?></p>
    <?php endif; ?> 

    <h2>Registrar nuevo profesor</h2>
    <form action="proceso_registrar_profesor.php" method="post">
        <input type="text" name="nombre" placeholder="Nombre completo" ><br><br>
        <input type="email" name="correo" placeholder="Correo electrónico" ><br><br>
        <input type="password" name="password" placeholder="Contraseña" ><br><br>
        <input type="submit" value="Registrar Profesor">
    </form>

    <hr>

    <h2>Lista de Profesores</h2>

    <?php
        // Recorre el array de profesores y muestra sus datos
        foreach($profesores as $profesor): ?>
        <div>
            <b>Nombre:</b> <?php echo $profesor['nombre'] ?><br>
            <b>Correo:</b> <?php echo $profesor['correo'] ?><br>
            <!-- Enlace para borrar al profesor -->
            
        <a href="./proceso_borrar_profesor.php?id=<?php echo $profesor['idUsuario']; ?>">Borrar</a><br>
        </div>
        <hr>
    <?php endforeach; ?>

    <center>
        <a href="./proceso_vista_admin.php">Ir a panel de admin</a>
    </center>
</body>
</html>