<?php
require __DIR__ . '/auth.php';
$pdo = db();
$quizId = (int)($_GET['quiz_id'] ?? 0);
$rollNo = trim($_GET['roll_no'] ?? '');
$name = trim($_GET['student_name'] ?? '');

$quizzes = $pdo->query('SELECT id, title, quiz_code FROM quizzes ORDER BY id DESC')->fetchAll();
$stats = $pdo->query('SELECT q.id, q.title, q.quiz_code, COUNT(a.id) participants FROM quizzes q LEFT JOIN attempts a ON a.quiz_id = q.id GROUP BY q.id ORDER BY q.id DESC')->fetchAll();

$sql = 'SELECT a.*, q.title quiz_title FROM attempts a JOIN quizzes q ON q.id = a.quiz_id WHERE 1=1';
$params = [];
if ($quizId) {
    $sql .= ' AND a.quiz_id = ?';
    $params[] = $quizId;
}
if ($rollNo !== '') {
    $sql .= ' AND a.roll_no LIKE ?';
    $params[] = '%' . $rollNo . '%';
}
if ($name !== '') {
    $sql .= ' AND a.student_name LIKE ?';
    $params[] = '%' . $name . '%';
}
$sql .= ' ORDER BY a.id DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$attempts = $stmt->fetchAll();
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard</title>
<style>body{font-family:Arial;background:#0b1220;color:#e2e8f0;margin:0}.wrap{padding:16px;max-width:1100px;margin:0 auto}.card{background:#1e293b;padding:14px;border-radius:10px;margin-bottom:12px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px}table{width:100%;border-collapse:collapse}th,td{border-bottom:1px solid #334155;padding:8px;text-align:left}input,select,button,a.btn{padding:8px;border-radius:6px;border:1px solid #475569;background:#0f172a;color:#fff;text-decoration:none}a.btn{display:inline-block}</style>
</head><body><div class="wrap">
<h2>Admin Dashboard</h2>
<div class="card"><a class="btn" href="create_quiz.php">Create Quiz</a> <a class="btn" href="export.php">Export CSV</a></div>
<div class="card"><h3>Participation by Quiz</h3><div class="grid"><?php foreach($stats as $s):?><div style="border:1px solid #334155;padding:10px;border-radius:8px"><strong><?=h($s['title'])?></strong><br>Code: <?=h($s['quiz_code'])?><br>Participants: <?= (int)$s['participants']?></div><?php endforeach;?></div></div>
<div class="card">
<form method="get" class="grid">
<select name="quiz_id"><option value="0">All Quizzes</option><?php foreach($quizzes as $q):?><option value="<?=$q['id']?>" <?=$quizId===$q['id']?'selected':''?>><?=h($q['title'])?></option><?php endforeach;?></select>
<input name="roll_no" placeholder="Filter Roll No" value="<?=h($rollNo)?>">
<input name="student_name" placeholder="Filter Name" value="<?=h($name)?>">
<button type="submit">Apply Filters</button>
</form>
</div>
<div class="card"><h3>Attempts</h3><table><thead><tr><th>ID</th><th>Quiz</th><th>Roll</th><th>Name</th><th>Section</th><th>Score</th><th>View</th></tr></thead><tbody>
<?php foreach($attempts as $a):?><tr><td><?=$a['id']?></td><td><?=h($a['quiz_title'])?></td><td><?=h($a['roll_no'])?></td><td><?=h($a['student_name'])?></td><td><?=h($a['section'])?></td><td><?=$a['score']?>/<?=$a['total_questions']?></td><td><a class="btn" href="view_attempt.php?id=<?=$a['id']?>">Details</a></td></tr><?php endforeach;?>
</tbody></table></div>
</div></body></html>
