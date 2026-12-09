<?php
require_once 'config.php'; require_role('student');
$stmt=$conn->prepare('SELECT student_id,student_no,department FROM students WHERE user_id=?');
$stmt->bind_param('i',$_SESSION['user_id']); $stmt->execute(); $student=$stmt->get_result()->fetch_assoc();
if (!$student) exit('Student profile is missing. Ask the administrator to create one.');
$_SESSION['student_id']=(int)$student['student_id'];
$q=$conn->prepare('SELECT COUNT(*) total FROM registrations WHERE student_id=?'); $q->bind_param('i',$student['student_id']); $q->execute(); $registered=(int)$q->get_result()->fetch_assoc()['total'];
$active=$conn->query("SELECT semester_name FROM semesters WHERE is_active=1 LIMIT 1")->fetch_assoc();
page_header('Student Dashboard');
?>
<div class="page-heading"><div><p class="eyebrow">STUDENT PORTAL</p><h1>Hello, <?=h($_SESSION['full_name'])?>.</h1><p class="muted">Your course advising overview.</p></div><span class="pill"><?=h($active['semester_name'] ?? 'No active semester')?></span></div>
<div class="stats"><div class="stat"><small>Student ID</small><strong><?=h($student['student_no'])?></strong></div><div class="stat"><small>Department</small><strong><?=h($student['department'])?></strong></div><div class="stat"><small>Registered sections</small><strong><?=$registered?></strong></div></div>
<div class="action-grid"><a class="action-card" href="offered_courses.php"><span>01</span><h3>Offered courses</h3><p>Explore courses, instructors, sections and available seats.</p><b>Browse courses →</b></a><a class="action-card" href="my_courses.php"><span>02</span><h3>My courses</h3><p>Review your registered sections and drop a course when needed.</p><b>View schedule →</b></a></div>
<?php page_footer(); ?>
