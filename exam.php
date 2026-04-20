<?php
session_start();
require __DIR__ . '/lib/db.php';

if (!isset($_SESSION['student'])) {
    redirect('index.php');
}

$config = require __DIR__ . '/config.php';
$durationSec = $config['app']['exam_duration_minutes'] * 60;
$student = $_SESSION['student'];
$quizId = (int)$student['quiz_id'];
$startTimestamp = (int)$student['started_at'];
$deadline = $startTimestamp + $durationSec;

if (time() > $deadline) {
    redirect('submit.php?auto=1');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id, question_text, option_a, option_b, option_c, option_d FROM questions WHERE quiz_id = ? ORDER BY id ASC');
$stmt->execute([$quizId]);
$questions = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Exam</title>
  <style>
    body{font-family:Arial,sans-serif;background:#020617;color:#e2e8f0;margin:0}
    .wrap{max-width:900px;margin:0 auto;padding:14px}
    .top{position:sticky;top:0;background:#111827;padding:10px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;z-index:5}
    .q{background:#1e293b;padding:16px;border-radius:10px;margin-top:12px}
    .options label{display:block;padding:8px;border:1px solid #334155;border-radius:8px;margin-top:6px}
    button{width:100%;margin-top:16px;padding:12px;border-radius:8px;border:0;background:#22c55e;font-weight:700;cursor:pointer}
    .warn{color:#fca5a5;font-size:.9rem}
  </style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <strong>Exam in progress</strong>
    <div>Time Left: <span id="timer"></span></div>
  </div>
  <p class="warn" id="warnText"></p>
  <form method="post" action="submit.php" id="examForm">
    <?php foreach ($questions as $index => $q): ?>
      <div class="q">
        <p><strong>Q<?= $index + 1 ?>.</strong> <?= h($q['question_text']) ?></p>
        <div class="options">
          <?php foreach (['a','b','c','d'] as $letter): $field = 'option_' . $letter; ?>
            <label><input type="radio" name="answers[<?= (int)$q['id'] ?>]" value="<?= $letter ?>"> <?= strtoupper($letter) ?>) <?= h($q[$field]) ?></label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
    <button type="submit">Submit Exam</button>
  </form>
</div>
<script>
const deadline = <?= $deadline ?> * 1000;
const timer = document.getElementById('timer');
const warnText = document.getElementById('warnText');
let warnings = 0;

function updateTimer(){
  const left = deadline - Date.now();
  if(left <= 0){
    document.getElementById('examForm').submit();
    return;
  }
  const min = Math.floor(left/60000);
  const sec = Math.floor((left%60000)/1000);
  timer.textContent = `${min}:${sec.toString().padStart(2,'0')}`;
}
setInterval(updateTimer,1000); updateTimer();

async function forceFullscreen(){
  try{
    if(!document.fullscreenElement){
      await document.documentElement.requestFullscreen();
    }
  }catch(e){
    warnText.textContent = 'Please allow full screen to continue the exam.';
  }
}
forceFullscreen();

document.addEventListener('fullscreenchange',()=>{
  if(!document.fullscreenElement){
    warnings++;
    alert('Warning: You are not allowed to exit fullscreen during exam.');
    warnText.textContent = `Fullscreen exit warnings: ${warnings}`;
    if(warnings >= 3){
      document.getElementById('examForm').submit();
    } else {
      forceFullscreen();
    }
  }
});

document.addEventListener('visibilitychange',()=>{
  if(document.hidden){
    warnings++;
    alert('Warning: Tab switch detected. Stay on exam screen.');
  }
});

document.addEventListener('keydown', (e)=>{
  if (e.key === 'PrintScreen' || (e.ctrlKey && e.shiftKey && ['S','s','I','i'].includes(e.key))) {
    e.preventDefault();
    alert('Vedavyas Reddy is not allowing screenshots.');
  }
});
</script>
</body>
</html>
