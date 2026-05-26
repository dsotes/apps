<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$user = getUsuarioActual();

if ($user['is_admin']) {
    $dicts = $db->query("SELECT * FROM dictionaries ORDER BY name")->fetchAll();
} else {
    $stmt = $db->prepare("SELECT * FROM dictionaries WHERE user_id IS NULL OR user_id = ? ORDER BY name");
    $stmt->execute([$user['id']]);
    $dicts = $stmt->fetchAll();
}

if (empty($dicts)) {
    $msg = 'No hay diccionarios disponibles. Crea uno primero.';
}
?>
<?php require_once 'header.php'; ?>
<h1>Configurar Examen</h1>
<?php if (isset($msg)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($msg) ?></div>
<?php else: ?>
<form method="post" action="test_take.php">
    <div class="form-group">
        <label for="mode">Modo</label>
        <select id="mode" name="mode">
            <option value="easy">Fácil (tipo test)</option>
            <option value="hard">Difícil (escribir respuesta)</option>
        </select>
    </div>
    <div class="form-group">
        <label for="num">Número de preguntas</label>
        <select id="num" name="num">
<?php foreach ([5, 10, 15, 20, 25, 30] as $n): ?>
            <option value="<?= $n ?>"><?= $n ?></option>
<?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Diccionarios incluidos</label>
<?php foreach ($dicts as $d):
    $stmt = $db->prepare("SELECT COUNT(*) FROM words WHERE dictionary_id = ?");
    $stmt->execute([$d['id']]);
    $cnt = $stmt->fetchColumn();
?>
        <div class="checkbox">
            <label>
                <input type="checkbox" name="dicts[]" value="<?= $d['id'] ?>" checked>
                <?= htmlspecialchars($d['name']) ?> (<?= $cnt ?> palabras)
            </label>
        </div>
<?php endforeach; ?>
    </div>
    <button type="submit" class="btn btn-primary">Comenzar Examen</button>
</form>
<?php endif; ?>
<?php require_once 'footer.php'; ?>
