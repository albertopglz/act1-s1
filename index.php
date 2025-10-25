<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (!empty($usuario) && !empty($password)) {
        $_SESSION['usuario'] = $usuario; // Guardar usuario
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Por favor ingresa usuario y contraseña.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Jerseys NBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="login-card">
                    <h3 class="text-center mb-3">Iniciar Sesión</h3>
                    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <input type="text" class="form-control mb-2" name="usuario" placeholder="Usuario" required>
                        <input type="password" class="form-control mb-2" name="password" placeholder="Contraseña" required>
                        <button class="btn btn-primary w-100 mt-2">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
