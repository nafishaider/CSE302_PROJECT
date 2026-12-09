<?php
require_once 'config.php'; require_role('student');
$student_id=(int)($_SESSION['student_id'] ?? 0);
$sql="SELECT r.registration_id,sec.section_id,c.course_code,c.course_title,c.credit,sec.section_no,i.instructor_name,sec.day_time,sec.room
FROM registrations r JOIN sections sec ON r.section_id=sec.section_id JOIN courses c ON sec.course_id=c.course_id
JOIN instructors i ON sec.instructor_id=i.instructor_id JOIN semesters sem ON sec.semester_id=sem.semester_id
WHERE r.student_id=? AND sem.is_active=1 ORDER BY c.course_code";
$stmt=$conn->prepare($sql); $stmt->bind_param('i',$student_id); $stmt->execute(); $rows=$stmt->get_result();
page_header('My Courses');
?>
<div class="page-heading"><div><p class="eyebrow">YOUR SCHEDULE</p><h1>My courses</h1><p class="muted">Your registered sections for the active semester.</p></div><a class="btn" href="offered_courses.php">Add a course</a></div>
<div class="table-wrap"><table><thead><tr><th>Course</th><th>Section</th><th>Instructor</th><th>Schedule / Room</th><th>Action</th></tr></thead><tbody>
<?php if($rows->num_rows): while($r=$rows->fetch_assoc()): ?><tr><td><b><?=h($r['course_code'])?></b><small><?=h($r['course_title'])?> · <?=h($r['credit'])?> credits</small></td><td><?=h($r['section_no'])?></td><td><?=h($r['instructor_name'])?></td><td><?=h($r['day_time'])?><small><?=h($r['room'])?></small></td><td><form method="post" action="drop_course.php" onsubmit="return confirm('Drop this course section?');"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><input type="hidden" name="registration_id" value="<?=(int)$r['registration_id']?>"><button class="btn danger small" type="submit">Drop</button></form></td></tr><?php endwhile; else: ?><tr><td colspan="5" class="empty">You have not registered for any courses yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer(); ?>
