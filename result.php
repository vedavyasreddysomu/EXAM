<?php
session_start();
require __DIR__ . '/lib/db.php';
if (!isset($_SESSION['result'])) {
    redirect('index.php');
}
$result = $_SESSION['result'];
unset($_SESSION['result']);
?>
<!doctype html>
<html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Result</title>
<style>body{font-family:Arial;background:#0f172a;color:#e2e8f0;display:grid;place-items:center;height:100vh;margin:0}.box{background:#1e293b;padding:20px;border-radius:10px;text-align:center}</style>
</head>
<body><div class="box"><h2>Exam Submitted</h2><p><?= h($result['name']) ?>, your score is <strong><?= (int)$result['score'] ?>/<?= (int)$result['total'] ?></strong>.</p><a href="index.php" style="color:#22c55e">Back to Home</a></div></body></html>
