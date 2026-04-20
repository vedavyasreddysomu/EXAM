<?php
require __DIR__ . '/auth.php';
$pdo = db();
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="quiz_attempts.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Attempt ID', 'Quiz', 'Roll Number', 'Name', 'Section', 'Score', 'Total Questions', 'Submitted At']);
$stmt = $pdo->query('SELECT a.id, q.title, a.roll_no, a.student_name, a.section, a.score, a.total_questions, a.submitted_at FROM attempts a JOIN quizzes q ON q.id = a.quiz_id ORDER BY a.id DESC');
while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
    fputcsv($out, $row);
}
fclose($out);
exit;
