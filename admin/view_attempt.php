<?php
require __DIR__ . '/auth.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT a.*, q.title FROM attempts a JOIN quizzes q ON q.id = a.quiz_id WHERE a.id = ?');
$stmt->execute([$id]);
$attempt = $stmt->fetch();
if (!$attempt) {
    redirect('dashboard.php');
}
$ans = $pdo->prepare('SELECT aa.*, qu.question_text, qu.correct_option FROM attempt_answers aa JOIN questions qu ON qu.id = aa.question_id WHERE aa.attempt_id = ? ORDER BY aa.id');
$ans->execute([$id]);
$answers = $ans->fetchAll();
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{font-family:Arial;background:#0b1220;color:#fff;padding:20px}.card{background:#1e293b;padding:12px;border-radius:8px;margin-bottom:10px}</style></head><body>
<h2>Attempt #<?=$id?></h2>
<p><a href="dashboard.php" style="color:#22c55e">Back</a></p>
<div class="card">Quiz: <?=h($attempt['title'])?><br>Student: <?=h($attempt['student_name'])?> (<?=h($attempt['roll_no'])?>)<br>Section: <?=h($attempt['section'])?><br>Score: <?=$attempt['score']?>/<?=$attempt['total_questions']?></div>
<?php foreach($answers as $i => $a):?><div class="card"><strong>Q<?=$i+1?></strong> <?=h($a['question_text'])?><br>Selected: <?=h(strtoupper($a['selected_option'] ?? '-'))?><br>Correct: <?=h(strtoupper($a['correct_option']))?><br>Status: <?=$a['is_correct'] ? 'Correct' : 'Wrong'?></div><?php endforeach;?>
</body></html>
