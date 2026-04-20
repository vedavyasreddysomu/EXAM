<?php
session_start();
require __DIR__ . '/lib/db.php';

if (!isset($_SESSION['student'])) {
    redirect('index.php');
}

$pdo = db();
$student = $_SESSION['student'];
$quizId = (int)$student['quiz_id'];
$answers = $_POST['answers'] ?? [];

$stmt = $pdo->prepare('SELECT id, correct_option FROM questions WHERE quiz_id = ?');
$stmt->execute([$quizId]);
$questions = $stmt->fetchAll();

$total = count($questions);
$score = 0;

$pdo->beginTransaction();
try {
    $attemptStmt = $pdo->prepare('INSERT INTO attempts (quiz_id, roll_no, student_name, section, score, total_questions, started_at, submitted_at) VALUES (?, ?, ?, ?, ?, ?, FROM_UNIXTIME(?), NOW())');

    $attemptStmt->execute([
        $quizId,
        $student['roll_no'],
        $student['student_name'],
        $student['section'],
        0,
        $total,
        (int)$student['started_at'],
    ]);

    $attemptId = (int)$pdo->lastInsertId();
    $ansStmt = $pdo->prepare('INSERT INTO attempt_answers (attempt_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?)');

    foreach ($questions as $q) {
        $qid = (int)$q['id'];
        $selected = strtolower($answers[$qid] ?? '');
        $isCorrect = (int)($selected !== '' && $selected === strtolower($q['correct_option']));
        if ($isCorrect) {
            $score++;
        }
        $ansStmt->execute([$attemptId, $qid, $selected ?: null, $isCorrect]);
    }

    $updStmt = $pdo->prepare('UPDATE attempts SET score = ? WHERE id = ?');
    $updStmt->execute([$score, $attemptId]);

    $pdo->commit();
    $_SESSION['result'] = [
        'score' => $score,
        'total' => $total,
        'name' => $student['student_name'],
    ];
    unset($_SESSION['student']);
    redirect('result.php');
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
