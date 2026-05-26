<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$stmt = $db->prepare("SELECT * FROM tests WHERE user_id = ? ORDER BY taken_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tests = $stmt->fetchAll();
?>
<?php require_once 'header.php'; ?>
<h1>Historial de Exámenes</h1>
<?php if (empty($tests)): ?>
    <p>No has realizado ningún examen todavía. <a href="test_config.php">¡Empieza uno!</a></p>
<?php else: ?>
<table class="table">
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Modo</th>
            <th>Preguntas</th>
            <th>Puntuación</th>
            <th>%</th>
            <th>Detalle</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($tests as $t): ?>
        <tr>
            <td><?= $t['taken_at'] ?></td>
            <td><?= $t['mode'] === 'easy' ? 'Fácil' : 'Difícil' ?></td>
            <td><?= $t['num_questions'] ?></td>
            <td><?= $t['score'] ?> / <?= $t['max_score'] ?></td>
            <td class="<?= $t['percentage'] >= 70 ? 'text-success' : ($t['percentage'] >= 40 ? 'text-warning' : 'text-danger') ?>">
                <?= $t['percentage'] ?>%
            </td>
            <td><a href="history_detail.php?id=<?= $t['id'] ?>" class="btn btn-sm">Ver</a></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require_once 'footer.php'; ?>
