<?php
require_once 'config.php'; require_role('student'); verify_csrf();
$student_id=(int)($_SESSION['student_id'] ?? 0); $section_id=filter_input(INPUT_POST,'section_id',FILTER_VALIDATE_INT);
if (!$student_id || !$section_id) { flash('Invalid student or section.','error'); header('Location: offered_courses.php'); exit; }
try {
    $conn->begin_transaction();
    $stmt=$conn->prepare('SELECT sec.seat_capacity,sec.enrolled FROM sections sec JOIN semesters sem ON sec.semester_id=sem.semester_id WHERE sec.section_id=? AND sem.is_active=1 FOR UPDATE');
    $stmt->bind_param('i',$section_id); $stmt->execute(); $section=$stmt->get_result()->fetch_assoc();
    if (!$section) throw new Exception('This section is not available for registration.');
    if ((int)$section['enrolled'] >= (int)$section['seat_capacity']) throw new Exception('Sorry, this section is full.');
    $check=$conn->prepare('SELECT registration_id FROM registrations WHERE student_id=? AND section_id=?');
    $check->bind_param('ii',$student_id,$section_id); $check->execute();
    if ($check->get_result()->num_rows) throw new Exception('You are already registered in this section.');
    $ins=$conn->prepare('INSERT INTO registrations(student_id,section_id) VALUES(?,?)'); $ins->bind_param('ii',$student_id,$section_id); $ins->execute();
    $upd=$conn->prepare('UPDATE sections SET enrolled=enrolled+1 WHERE section_id=?'); $upd->bind_param('i',$section_id); $upd->execute();
    $conn->commit(); flash('Course added successfully.');
} catch (Throwable $e) { $conn->rollback(); flash($e instanceof mysqli_sql_exception ? 'Registration could not be completed. Check your current registrations.' : $e->getMessage(),'error'); }
header('Location: offered_courses.php'); exit;
