<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();
$testId = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM tests WHERE id = ? AND user_id = ?");
$stmt->execute([$testId, $_SESSION['user_id']]);
$test = $stmt->fetch();

if (!$test) {
    header('Location: history.php');
    exit;
}

$stmt = $db->prepare("SELECT ta.*, w.english FROM test_answers ta JOIN words w ON ta.word_id = w.id WHERE ta.test_id = ?");
$stmt->execute([$testId]);
$answers = $stmt->fetchAll();
?>
<?php require_once 'header.php'; ?>
<h1>Detalle del Examen</h1>
<p><a href="history.php" class="btn">← Volver</a></p>

<div class="result-summary">
    <p><strong>Fecha:</strong> <?= $test['taken_at'] ?></p>
    <p><strong>Modo:</strong> <?= $test['mode'] === 'easy' ? 'Fácil' : 'Difícil' ?></p>
    <p><strong>Puntuación:</strong> <?= $test['score'] ?> / <?= $test['max_score'] ?> (<?= $test['percentage'] ?>%)</p>
</div>

<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Inglés</th>
            <th>Tu respuesta</th>
            <th>Correcta</th>
            <th>Puntos</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($answers as $i => $a): ?>
        <tr class="<?= $a['score'] >= 1.0 ? 'row-correct' : ($a['score'] > 0 ? 'row-half' : 'row-wrong') ?>">
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($a['english']) ?></td>
            <td><?= htmlspecialchars($a['user_answer'] ?: '(vacío)') ?></td>
            <td><?= htmlspecialchars($a['correct_answer']) ?></td>
            <td><?= $a['score'] ?> / <?= $a['max_score'] ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php require_once 'footer.php'; ?>
