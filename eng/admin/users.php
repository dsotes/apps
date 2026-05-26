<?php
session_start();
require_once __DIR__ . '/../db.php';
requireAdmin();

$db = getDB();
$users = $db->query("SELECT id, username, is_admin, created_at FROM users ORDER BY username")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php require_once __DIR__ . '/../header.php'; ?>
<h1>Gestión de Usuarios</h1>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<p><a href="users_edit.php" class="btn btn-primary">+ Nuevo Usuario</a></p>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Admin</th>
            <th>Creado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= $u['is_admin'] ? 'Sí' : 'No' ?></td>
            <td><?= $u['created_at'] ?></td>
            <td>
                <a href="users_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm">Editar</a>
<?php if ($u['id'] !== $_SESSION['user_id']): ?>
                <a href="users_edit.php?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
<?php endif; ?>
            </td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../footer.php'; ?>
