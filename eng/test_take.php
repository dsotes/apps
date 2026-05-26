<?php
session_start();
require_once 'db.php';
requireLogin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['mode'])) {
    header('Location: test_config.php');
    exit;
}

$mode = $_POST['mode'];
$num = min((int)($_POST['num'] ?? 10), 100);
$dictIds = $_POST['dicts'] ?? [];

if (empty($dictIds)) {
    header('Location: test_config.php');
    exit;
}

$placeholders = implode(',', array_fill(0, count($dictIds), '?'));
$stmt = $db->prepare("SELECT id, english, spanish FROM words WHERE dictionary_id IN ($placeholders)");
$stmt->execute($dictIds);
$allWords = $stmt->fetchAll();

if (count($allWords) < 1) {
    header('Location: test_config.php');
    exit;
}

shuffle($allWords);
$selected = array_slice($allWords, 0, min($num, count($allWords)));

$questions = [];
foreach ($selected as $word) {
    $q = [
        'word_id' => $word['id'],
        'english' => $word['english'],
        'correct' => $word['spanish'],
    ];
    if ($mode === 'easy') {
        $options = [$word['spanish']];
        $candidates = array_filter($allWords, fn($w) => $w['id'] !== $word['id']);
        $candidates = array_values($candidates);
        shuffle($candidates);
        foreach ($candidates as $cand) {
            if (count($options) >= 4) break;
            if (!in_array($cand['spanish'], $options)) {
                $options[] = $cand['spanish'];
            }
        }
        shuffle($options);
        $q['options'] = $options;
    }
    $questions[] = $q;
}
?>
<?php require_once 'header.php'; ?>
<h1>Examen - <?= $mode === 'easy' ? 'Modo Fácil' : 'Modo Difícil' ?></h1>
<form method="post" action="test_result.php">
    <input type="hidden" name="mode" value="<?= $mode ?>">
    <input type="hidden" name="num" value="<?= count($questions) ?>">
<?php foreach ($questions as $i => $q): ?>
    <div class="question">
        <p class="question-text">
            <strong><?= ($i + 1) ?>.</strong>
            Traduce: <span class="word-english"><?= htmlspecialchars($q['english']) ?></span>
        </p>
        <input type="hidden" name="q[<?= $i ?>][word_id]" value="<?= $q['word_id'] ?>">
        <input type="hidden" name="q[<?= $i ?>][correct]" value="<?= htmlspecialchars($q['correct']) ?>">
<?php if ($mode === 'easy'): ?>
        <div class="options">
<?php foreach ($q['options'] as $opt): ?>
            <label class="option">
                <input type="radio" name="q[<?= $i ?>][answer]" value="<?= htmlspecialchars($opt) ?>" required>
                <?= htmlspecialchars($opt) ?>
            </label>
<?php endforeach; ?>
        </div>
<?php else: ?>
        <div class="form-group">
            <input type="text" name="q[<?= $i ?>][answer]" class="input-answer" placeholder="Escribe la respuesta..." required autocomplete="off">
        </div>
<?php endif; ?>
    </div>
<?php endforeach; ?>
    <button type="submit" class="btn btn-primary">Enviar respuestas</button>
</form>
<?php require_once 'footer.php'; ?>
