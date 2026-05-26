<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$user = getUsuarioActual();
$dictId = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM dictionaries WHERE id = ?");
$stmt->execute([$dictId]);
$dict = $stmt->fetch();

if (!$dict || (!$user['is_admin'] && $dict['user_id'] != $user['id'])) {
    header('Location: dictionaries.php');
    exit;
}

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $english = trim($_POST['english'] ?? '');
        $spanish = trim($_POST['spanish'] ?? '');
        if ($english === '' || $spanish === '') {
            $error = 'Ambos campos son requeridos.';
        } else {
            $stmt = $db->prepare("INSERT INTO words (dictionary_id, english, spanish) VALUES (?, ?, ?)");
            $stmt->execute([$dictId, $english, $spanish]);
            $msg = 'Palabra añadida.';
        }
    } elseif (isset($_POST['delete_word'])) {
        $stmt = $db->prepare("DELETE FROM words WHERE id = ? AND dictionary_id = ?");
        $stmt->execute([(int)$_POST['delete_word'], $dictId]);
        $msg = 'Palabra eliminada.';
    } elseif (isset($_POST['import'])) {
        $lines = explode("\n", trim($_POST['bulk']));
        $count = 0;
        $stmt = $db->prepare("INSERT INTO words (dictionary_id, english, spanish) VALUES (?, ?, ?)");
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;
            $parts = explode(';', $line, 2);
            if (count($parts) === 2) {
                $stmt->execute([$dictId, trim($parts[0]), trim($parts[1])]);
                $count++;
            }
        }
        $msg = "$count palabras importadas.";
    }
}

$stmt = $db->prepare("SELECT * FROM words WHERE dictionary_id = ? ORDER BY english");
$stmt->execute([$dictId]);
$words = $stmt->fetchAll();
?>
<?php require_once 'header.php'; ?>
<h1>Palabras: <?= htmlspecialchars($dict['name']) ?></h1>
<p><a href="dictionaries.php" class="btn">← Volver</a></p>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<h2>Añadir palabra</h2>
<form method="post" class="inline-form">
    <input type="text" name="english" placeholder="Inglés" required>
    <input type="text" name="spanish" placeholder="Español" required>
    <button type="submit" name="add" class="btn btn-primary">Añadir</button>
</form>

<h2>Importar palabras</h2>
<form method="post">
    <div class="form-group">
        <textarea name="bulk" rows="5" placeholder="Una palabra por línea: inglés; español"></textarea>
    </div>
    <button type="submit" name="import" class="btn">Importar</button>
</form>

<h2>Palabras (<?= count($words) ?>)</h2>
<table class="table">
    <thead>
        <tr>
            <th>Inglés</th>
            <th>Español</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($words as $w): ?>
        <tr>
            <td><?= htmlspecialchars($w['english']) ?></td>
            <td><?= htmlspecialchars($w['spanish']) ?></td>
            <td>
                <form method="post" style="display:inline">
                    <button type="submit" name="delete_word" value="<?= $w['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
<?php endforeach; ?>
<?php if (empty($words)): ?>
        <tr><td colspan="3" class="text-center">No hay palabras en este diccionario.</td></tr>
<?php endif; ?>
    </tbody>
</table>
<?php require_once 'footer.php'; ?>
