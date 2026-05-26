<?php
session_start();
require_once __DIR__ . '/../db.php';
requireAdmin();

$db = getDB();
$error = '';
$success = '';
$user = ['id' => '', 'username' => '', 'is_admin' => 0];

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND id != ?");
    $stmt->execute([(int)$_GET['delete'], $_SESSION['user_id']]);
    header('Location: users.php?msg=Usuario eliminado');
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $user = $stmt->fetch();
    if (!$user) {
        header('Location: users.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;
    $id = $_POST['id'] ?? '';

    if ($username === '') {
        $error = 'El nombre de usuario es requerido.';
    } else {
        try {
            if ($id) {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("UPDATE users SET username = ?, password_hash = ?, is_admin = ? WHERE id = ?");
                    $stmt->execute([$username, $hash, $is_admin, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE users SET username = ?, is_admin = ? WHERE id = ?");
                    $stmt->execute([$username, $is_admin, $id]);
                }
                $success = 'Usuario actualizado.';
            } else {
                if ($password === '') {
                    $error = 'La contraseña es requerida para nuevos usuarios.';
                } else {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("INSERT INTO users (username, password_hash, is_admin) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $hash, $is_admin]);
                    $success = 'Usuario creado.';
                    $user = ['id' => '', 'username' => '', 'is_admin' => 0];
                }
            }
        } catch (PDOException $e) {
            $error = 'Error: ' . ($e->getCode() === '23000' ? 'El usuario ya existe.' : $e->getMessage());
        }
    }
}
?>
<?php require_once __DIR__ . '/../header.php'; ?>
<h1><?= $user['id'] ? 'Editar Usuario' : 'Nuevo Usuario' ?></h1>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <div class="form-group">
        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Contraseña <?= $user['id'] ? '(dejar vacío para mantener)' : '' ?></label>
        <input type="password" id="password" name="password">
    </div>
    <div class="form-group">
        <label>
            <input type="checkbox" name="is_admin" value="1" <?= $user['is_admin'] ? 'checked' : '' ?>>
            Administrador
        </label>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="users.php" class="btn">Cancelar</a>
</form>
<?php require_once __DIR__ . '/../footer.php'; ?>
