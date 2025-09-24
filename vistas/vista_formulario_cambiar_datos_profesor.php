<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Cambiar datos profesor</title>
    <link rel="stylesheet" href="./assets/estilo.css">
</head>
<body>
    <h1>Cambiar datos del profesor</h1>
    

    <form action="./proceso_cambiar_datos_profesor.php" method="post">
        
        <!-- Campo oculto con el id del profesor (para identificar qué profesor actualizar) -->
        <input type="hidden" name="id" value="<?php echo ($profesor['idUsuario']); ?>" />
        
        <!-- Campo para editar el nombre, con valor precargado del profesor -->
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre"  value="<?php echo ($profesor['nombre']); ?>" ><br><br>
        
        <!-- Campo para editar el correo, con valor precargado del profesor -->
        <label for="correo">Correo:</label>
        <input type="email" name="correo"  value="<?php echo ($profesor['correo']); ?>" ><br><br>
        
        <label for="password">Contraseña:</label>
        <input type="password" name="password"  placeholder="Dejar en blanco para no cambiar"><br><br>
        
        <input type="submit" value="Actualizar datos">
    </form>
    <center>
        <a href="./proceso_vista_profesor.php">Ir a panel del profesor</a>
    </center>
</body>
</html>
