<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header('Location: index.php');
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Jerseys NBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Jerseys NBA</a>
            <span class="navbar-text">Hola, <?= htmlspecialchars($usuario) ?></span>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="images/luka.jpg" class="card-img-top" alt="Jersey Luka Dončić">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jersey Luka Dončić</h5>
                        <p class="card-text">$120.00</p>
                        <button class="btn btn-primary agregar-carrito">Agregar al carrito</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="images/jokic.jpg" class="card-img-top" alt="Jersey Nikola Jokić">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jersey Nikola Jokić</h5>
                        <p class="card-text">$130.00</p>
                        <button class="btn btn-primary agregar-carrito">Agregar al carrito</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
