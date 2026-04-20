<?php
require __DIR__ . '/auth.php';
$pdo = db();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $code = trim($_POST['quiz_code'] ?? '');
    if ($title && $code) {
        $stmt = $pdo->prepare('INSERT INTO quizzes (title, quiz_code, is_active) VALUES (?, ?, 1)');
        $stmt->execute([$title, $code]);
        $quizId = (int)$pdo->lastInsertId();
        redirect('add_question.php?quiz_id=' . $quizId);
    } else {
        $msg = 'Title and code required.';
    }
}
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{font-family:Arial;background:#0b1220;color:#fff;padding:20px}input,button{display:block;width:100%;max-width:400px;padding:10px;margin-top:10px}</style></head><body><h2>Create Quiz</h2><?php if($msg):?><p><?=h($msg)?></p><?php endif;?><form method="post"><input name="title" placeholder="Quiz title" required><input name="quiz_code" placeholder="Quiz code e.g. MATH-1" required><button>Create & Add Questions</button></form></body></html>
