<?php
require __DIR__ . '/auth.php';
$pdo = db();
$quizId = (int)($_GET['quiz_id'] ?? $_POST['quiz_id'] ?? 0);
if (!$quizId) {
    redirect('dashboard.php');
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = trim($_POST['question_text'] ?? '');
    $a = trim($_POST['option_a'] ?? '');
    $b = trim($_POST['option_b'] ?? '');
    $c = trim($_POST['option_c'] ?? '');
    $d = trim($_POST['option_d'] ?? '');
    $correct = strtolower(trim($_POST['correct_option'] ?? ''));
    if ($q && $a && $b && $c && $d && in_array($correct, ['a', 'b', 'c', 'd'], true)) {
        $stmt = $pdo->prepare('INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$quizId, $q, $a, $b, $c, $d, $correct]);
        $msg = 'Question added.';
    } else {
        $msg = 'Fill all fields correctly.';
    }
}
$questions = $pdo->prepare('SELECT id, question_text FROM questions WHERE quiz_id = ? ORDER BY id DESC');
$questions->execute([$quizId]);
$list = $questions->fetchAll();
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{font-family:Arial;background:#0b1220;color:#fff;padding:20px}input,textarea,select,button{display:block;width:100%;max-width:700px;padding:10px;margin-top:10px}li{margin:6px 0}</style></head><body>
<h2>Add Questions (Quiz #<?=$quizId?>)</h2>
<p><a href="dashboard.php" style="color:#22c55e">Back to dashboard</a></p>
<?php if($msg):?><p><?=h($msg)?></p><?php endif;?>
<form method="post">
<input type="hidden" name="quiz_id" value="<?=$quizId?>">
<textarea name="question_text" placeholder="Question" required></textarea>
<input name="option_a" placeholder="Option A" required>
<input name="option_b" placeholder="Option B" required>
<input name="option_c" placeholder="Option C" required>
<input name="option_d" placeholder="Option D" required>
<select name="correct_option" required><option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option></select>
<button>Add Question</button>
</form>
<h3>Existing Questions</h3><ol><?php foreach($list as $item):?><li><?=h($item['question_text'])?></li><?php endforeach;?></ol>
</body></html>
