<?php
require_once 'config.php'; require_role('student'); verify_csrf();
$student_id=(int)($_SESSION['student_id'] ?? 0); $registration_id=filter_input(INPUT_POST,'registration_id',FILTER_VALIDATE_INT);
if (!$student_id || !$registration_id) { flash('Invalid registration.','error'); header('Location: my_courses.php'); exit; }
try {
    $conn->begin_transaction();
    $stmt=$conn->prepare('SELECT section_id FROM registrations WHERE registration_id=? AND student_id=? FOR UPDATE');
    $stmt->bind_param('ii',$registration_id,$student_id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
    if (!$row) throw new Exception('Registration not found.');
    $del=$conn->prepare('DELETE FROM registrations WHERE registration_id=? AND student_id=?'); $del->bind_param('ii',$registration_id,$student_id); $del->execute();
    $upd=$conn->prepare('UPDATE sections SET enrolled=GREATEST(enrolled-1,0) WHERE section_id=?'); $upd->bind_param('i',$row['section_id']); $upd->execute();
    $conn->commit(); flash('Course dropped successfully.');
} catch(Throwable $e) { $conn->rollback(); flash($e->getMessage(),'error'); }
header('Location: my_courses.php'); exit;
