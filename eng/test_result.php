<?php
session_start();
require_once 'db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['q'])) {
    header('Location: test_config.php');
    exit;
}

$db = getDB();
$userId = $_SESSION['user_id'];
$mode = $_POST['mode'];
$num = (int)$_POST['num'];
$answers = $_POST['q'];

$score = 0.0;
$maxScore = (float)$num;
$results = [];

foreach ($answers as $i => $a) {
    $userAnswer = trim($a['answer'] ?? '');
    $correct = $a['correct'];
    $wordId = (int)$a['word_id'];
    $questionScore = calculateScore($userAnswer, $correct, $mode);
    $score += $questionScore;
    $results[] = [
        'word_id' => $wordId,
        'user_answer' => $userAnswer,
        'correct' => $correct,
        'score' => $questionScore,
        'max_score' => 1.0,
    ];
}

$percentage = $maxScore > 0 ? round(($score / $maxScore) * 100, 1) : 0;

$db->beginTransaction();
try {
    $stmt = $db->prepare("INSERT INTO tests (user_id, mode, num_questions, score, max_score, percentage) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $mode, $num, $score, $maxScore, $percentage]);
    $testId = $db->lastInsertId();

    $stmtA = $db->prepare("INSERT INTO test_answers (test_id, word_id, user_answer, correct_answer, score, max_score) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($results as $r) {
        $stmtA->execute([$testId, $r['word_id'], $r['user_answer'], $r['correct'], $r['score'], $r['max_score']]);
    }
    $db->commit();
} catch (Exception $e) {
    $db->rollBack();
    $error = 'Error al guardar: ' . $e->getMessage();
}
?>
<?php require_once 'header.php'; ?>
<h1>Resultado del Examen</h1>

<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="result-summary">
    <p><strong>Modo:</strong> <?= $mode === 'easy' ? 'Fácil' : 'Difícil' ?></p>
    <p><strong>Preguntas:</strong> <?= $num ?></p>
    <p><strong>Puntuación:</strong> <?= $score ?> / <?= $maxScore ?></p>
    <p><strong>Aciertos:</strong> <?= array_sum(array_map(fn($r) => $r['score'] >= 1.0 ? 1 : 0, $results)) ?> / <?= $num ?></p>
    <p class="percentage <?= $percentage >= 70 ? 'text-success' : ($percentage >= 40 ? 'text-warning' : 'text-danger') ?>">
        <strong><?= $percentage ?>%</strong>
    </p>
</div>

<h2>Detalle</h2>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Respuesta</th>
            <th>Correcta</th>
            <th>Puntos</th>
        </tr>
    </thead>
    <tbody>
<?php foreach ($results as $i => $r):
    $word = $db->prepare("SELECT english FROM words WHERE id = ?");
    $word->execute([$r['word_id']]);
    $w = $word->fetch();
?>
        <tr class="<?= $r['score'] >= 1.0 ? 'row-correct' : ($r['score'] > 0 ? 'row-half' : 'row-wrong') ?>">
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($w['english'] ?? '?') ?> → <?= htmlspecialchars($r['user_answer'] ?: '(vacío)') ?></td>
            <td><?= htmlspecialchars($r['correct']) ?></td>
            <td><?= $r['score'] ?> / <?= $r['max_score'] ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<p><a href="test_config.php" class="btn btn-primary">Otro examen</a> <a href="history.php" class="btn">Ver historial</a></p>
<?php require_once 'footer.php'; ?>
