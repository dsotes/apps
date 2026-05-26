<?php
session_start();
require_once 'db.php';
requireLogin();
$user = getUsuarioActual();
?>
<?php require_once 'header.php'; ?>
<div class="dashboard">
    <h1>Bienvenido, <?= htmlspecialchars($user['username']) ?></h1>
    <div class="card-grid">
        <a href="test_config.php" class="card">
            <h3>📝 Realizar Examen</h3>
            <p>Pon a prueba tu vocabulario con un examen aleatorio.</p>
        </a>
        <a href="dictionaries.php" class="card">
            <h3>📖 Diccionarios</h3>
            <p>Gestiona tus diccionarios de vocabulario.</p>
        </a>
        <a href="history.php" class="card">
            <h3>📊 Historial</h3>
            <p>Revisa tus exámenes anteriores y resultados.</p>
        </a>
<?php if ($user['is_admin']): ?>
        <a href="admin/users.php" class="card">
            <h3>👥 Usuarios</h3>
            <p>Administra los usuarios del sistema.</p>
        </a>
<?php endif; ?>
    </div>
</div>
<?php require_once 'footer.php'; ?>
