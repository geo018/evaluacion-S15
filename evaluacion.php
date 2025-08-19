<?php
$errores = "";
$nombre = '';
$correo = '';
$mensaje = '';
$message = '';

if (isset($_POST["submit"])) {
    $nombre = $_POST["nombre"] ?? '';
    $correo = $_POST["correo"] ?? '';
    $mensaje = $_POST["mensaje"] ?? '';

    if (empty($nombre)) {
        $errores .= "Por favor agrega un nombre <br>";
    } else {
        $nombre = filter_var($nombre, FILTER_SANITIZE_STRING);
    }

    if (empty($correo)) {
        $errores .= "Por favor agrega un correo <br>";
    } elseif (strpos($correo, 'ximena') !== false && $correo !== 'ximena@gmail.com') {
        $errores .= "Por favor ingresa un correo válido <br>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores .= "Por favor ingresa un correo válido <br>";
    } else {
        $correo = filter_var($correo, FILTER_SANITIZE_EMAIL);
    }

    if (empty($mensaje)) {
        $errores .= "Por favor agrega un mensaje <br>";
    } else {
        $mensaje = filter_var($mensaje, FILTER_SANITIZE_STRING);
    }

    if (empty($errores)) {
        if ($nombre === 'ximena' && $correo === 'ximena@gmail.com' && !empty($mensaje)) {
            $message = "¡Correo enviado con éxito!";
            $nombre = '';
            $correo = '';
            $mensaje = '';
        } else {
            $errores = "Error: Nombre, correo o mensaje no coinciden. <br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Formulario de Contacto</title>
</head>
<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <input type="text" name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>">
        </div>
        <div class="form-group">
            <input type="text" name="correo" placeholder="Correo" value="<?php echo htmlspecialchars($correo ?? ''); ?>">
        </div>
        <div class="form-group">
            <textarea name="mensaje" placeholder="Mensaje"><?php echo htmlspecialchars($mensaje ?? ''); ?></textarea>
        </div>
        <?php if (isset($_POST["submit"]) && (!empty($errores) || !empty($message))): ?>
            <div class="error <?php echo !empty($errores) ? 'red' : 'green'; ?>">
                <?php echo !empty($errores) ? $errores : $message; ?>
            </div>
        <?php endif; ?>
        <button type="submit" name="submit" value="Enviar">Enviar Correo</button>
    </form>
</body>
</html>