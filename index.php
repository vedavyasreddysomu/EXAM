<?php
session_start();
require __DIR__ . '/lib/db.php';

$pdo = db();
$quizzes = $pdo->query('SELECT id, title, quiz_code FROM quizzes WHERE is_active = 1 ORDER BY id DESC')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quizId = (int)($_POST['quiz_id'] ?? 0);
    $rollNo = trim($_POST['roll_no'] ?? '');
    $studentName = trim($_POST['student_name'] ?? '');
    $section = trim($_POST['section'] ?? '');

    if (!$quizId || $rollNo === '' || $studentName === '' || !in_array($section, ['A', 'B', 'C', 'D'], true)) {
        $error = 'Please fill all required details and select section A/B/C/D.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM attempts WHERE quiz_id = ? AND roll_no = ?');
        $stmt->execute([$quizId, $rollNo]);
        if ($stmt->fetch()) {
            $error = 'This roll number has already submitted this quiz.';
        } else {
            $_SESSION['student'] = [
                'quiz_id' => $quizId,
                'roll_no' => $rollNo,
                'student_name' => $studentName,
                'section' => $section,
                'started_at' => time(),
            ];
            redirect('exam.php');
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quiz Login</title>
  <style>
    body{font-family:Arial,sans-serif;background:#0f172a;color:#e2e8f0;margin:0}
    .container{max-width:560px;margin:24px auto;padding:20px}
    .card{background:#1e293b;padding:20px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.2)}
    label{display:block;margin:.5rem 0 .25rem}
    input,select,button{width:100%;padding:12px;border-radius:8px;border:1px solid #334155;background:#0f172a;color:#e2e8f0}
    .sections{display:grid;grid-template-columns:repeat(4,1fr);gap:8px}
    .sec{display:flex;align-items:center;justify-content:center;gap:6px;padding:10px;border:1px solid #334155;border-radius:8px}
    button{background:#22c55e;border:none;font-weight:bold;cursor:pointer;margin-top:12px}
    .error{background:#7f1d1d;padding:10px;border-radius:8px;margin-bottom:10px}
    @media (max-width:600px){.container{padding:12px;margin:8px auto}}
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h2>Student Exam Login</h2>
      <p>Enter your details and start the exam.</p>
      <?php if ($error): ?><div class="error"><?= h($error) ?></div><?php endif; ?>
      <form method="post">
        <label>Quiz</label>
        <select name="quiz_id" required>
          <option value="">Select Quiz</option>
          <?php foreach ($quizzes as $quiz): ?>
            <option value="<?= (int)$quiz['id'] ?>"><?= h($quiz['title']) ?> (<?= h($quiz['quiz_code']) ?>)</option>
          <?php endforeach; ?>
        </select>

        <label>Roll Number</label>
        <input name="roll_no" required>

        <label>Student Name</label>
        <input name="student_name" required>

        <label>Section</label>
        <div class="sections">
          <?php foreach (['A', 'B', 'C', 'D'] as $sec): ?>
          <label class="sec"><input type="radio" name="section" value="<?= $sec ?>" required> <?= $sec ?></label>
          <?php endforeach; ?>
        </div>

        <button type="submit">Start Exam</button>
      </form>
    </div>
  </div>
</body>
</html>
