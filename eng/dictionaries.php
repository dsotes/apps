<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$user = getUsuarioActual();
$isAdmin = $user['is_admin'];

if ($isAdmin) {
    $dicts = $db->query("SELECT d.*, u.username FROM dictionaries d LEFT JOIN users u ON d.user_id = u.id ORDER BY d.name")->fetchAll();
} else {
    $stmt = $db->prepare("SELECT d.*, u.username FROM dictionaries d LEFT JOIN users u ON d.user_id = u.id WHERE d.user_id IS NULL OR d.user_id = ? ORDER BY d.name");
    $stmt->execute([$user['id']]);
    $dicts = $stmt->fetchAll();
}

$msg = $_GET['msg'] ?? '';
?>
<?php require_once 'header.php'; ?>
<h1>Diccionarios</h1>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<p><a href="dictionaries_edit.php" class="btn btn-primary">+ Nuevo Diccionario</a></p>
<table class="table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Propietario</th>
            <th>Palabras</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($dicts as $d):
    $stmt = $db->prepare("SELECT COUNT(*) FROM words WHERE dictionary_id = ?");
    $stmt->execute([$d['id']]);
    $wordCount = $stmt->fetchColumn();
?>
        <tr>
            <td><?= htmlspecialchars($d['name']) ?></td>
            <td><?= htmlspecialchars($d['description']) ?></td>
            <td><?= $d['username'] ? htmlspecialchars($d['username']) : 'Sistema' ?></td>
            <td><?= $wordCount ?></td>
            <td>
                <a href="dictionaries_words.php?id=<?= $d['id'] ?>" class="btn btn-sm">Palabras</a>
                <a href="dictionaries_edit.php?id=<?= $d['id'] ?>" class="btn btn-sm">Editar</a>
<?php if ($isAdmin || $d['user_id'] == $user['id']): ?>
                <a href="dictionaries_edit.php?delete=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar diccionario y todas sus palabras?')">Eliminar</a>
<?php endif; ?>
            </td>
        </tr>
<?php endforeach; ?>
<?php if (empty($dicts)): ?>
        <tr><td colspan="5" class="text-center">No hay diccionarios.</td></tr>
<?php endif; ?>
    </tbody>
</table>
<?php require_once 'footer.php'; ?>
