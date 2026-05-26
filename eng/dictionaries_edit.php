<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$user = getUsuarioActual();
$error = '';
$success = '';
$dict = ['id' => '', 'name' => '', 'description' => ''];

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("SELECT * FROM dictionaries WHERE id = ?");
    $stmt->execute([$id]);
    $d = $stmt->fetch();
    if ($d && ($user['is_admin'] || $d['user_id'] == $user['id'])) {
        $db->prepare("DELETE FROM dictionaries WHERE id = ?")->execute([$id]);
    }
    header('Location: dictionaries.php?msg=Diccionario eliminado');
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM dictionaries WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $dict = $stmt->fetch();
    if (!$dict || (!$user['is_admin'] && $dict['user_id'] != $user['id'])) {
        header('Location: dictionaries.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $id = $_POST['id'] ?? '';

    if ($name === '') {
        $error = 'El nombre es requerido.';
    } else {
        try {
            if ($id) {
                $stmt = $db->prepare("UPDATE dictionaries SET name = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $description, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO dictionaries (name, description, user_id) VALUES (?, ?, ?)");
                $stmt->execute([$name, $description, $user['id']]);
            }
            $success = $id ? 'Diccionario actualizado.' : 'Diccionario creado.';
            if (!$id) $dict = ['id' => '', 'name' => '', 'description' => ''];
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<?php require_once 'header.php'; ?>
<h1><?= $dict['id'] ? 'Editar Diccionario' : 'Nuevo Diccionario' ?></h1>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $dict['id'] ?>">
    <div class="form-group">
        <label for="name">Nombre</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($dict['name']) ?>" required>
    </div>
    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="3"><?= htmlspecialchars($dict['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="dictionaries.php" class="btn">Cancelar</a>
</form>
<?php require_once 'footer.php'; ?>
