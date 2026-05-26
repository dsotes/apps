<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vocabulario de Inglés</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <div class="nav-inner">
        <a href="dashboard.php" class="nav-brand">Vocabulario EN</a>
        <div class="nav-links">
<?php if (isLoggedIn()): ?>
            <a href="test_config.php">Examen</a>
            <a href="dictionaries.php">Diccionarios</a>
            <a href="history.php">Historial</a>
<?php if (isAdmin()): ?>
            <a href="admin/users.php">Usuarios</a>
<?php endif; ?>
            <span class="nav-user"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="logout.php">Cerrar sesión</a>
<?php endif; ?>
        </div>
    </div>
</nav>
<main class="container">
