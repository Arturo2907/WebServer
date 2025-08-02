<?php
// Incluye tu archivo de conexión
include('conexion.php');

// Variable para mensajes
$mensaje = "";

// Verifica si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoge los valores del formulario
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $rol = $_POST['rol'];

    // --- Inserción Segura usando Sentencias Preparadas ---
    // Prepara la consulta SQL para evitar inyecciones SQL
    $sql = "INSERT INTO login (usuario, pass, rol) VALUES (?, ?, ?)";
    
    // Prepara la sentencia
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        // Vincula los parámetros (s = string)
        mysqli_stmt_bind_param($stmt, "sss", $usuario, $contrasena, $rol);

        // Ejecuta la sentencia
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "✅ Usuario agregado correctamente.";
        } else {
            $mensaje = "❌ Error al agregar el usuario: " . mysqli_stmt_error($stmt);
        }
        
        // Cierra la sentencia
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "❌ Error al preparar la consulta.";
    }
}

// Cierra la conexión
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Usuario</title>
    <link rel="stylesheet" href="vaidroll.css">
</head>
<body>
    <div class="caja1">
        <form action="agregar_usuario.php" method="POST">
            <h1>Agregar Usuario</h1>
            
            <?php if (!empty($mensaje)): ?>
                <p style="text-align:center; color: #00f5d4;"><?php echo $mensaje; ?></p>
            <?php endif; ?>

            <label class="ub1" for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label class="ub1" for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>

            <label class="ub1" for="rol">Rol:</label>
            <input type="text" id="rol" name="rol" required>

            <input type="submit" value="Guardar Usuario">
            
            <a href="pag_admin.php" style="display:inline-block; width:48%; text-align:center; padding: 0.8em; background-color:#555; color:white; text-decoration:none; border-radius:5px; box-sizing: border-box;">Regresar</a>
            
        </form>
    </div>
</body>
</html>
