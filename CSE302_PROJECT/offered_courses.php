<?php
require_once 'config.php'; require_role('student');
$student_id=(int)($_SESSION['student_id'] ?? 0);
if (!$student_id) { $s=$conn->prepare('SELECT student_id FROM students WHERE user_id=?'); $s->bind_param('i',$_SESSION['user_id']); $s->execute(); $student_id=(int)($s->get_result()->fetch_assoc()['student_id'] ?? 0); $_SESSION['student_id']=$student_id; }
$sql="SELECT sec.section_id,c.course_code,c.course_title,c.credit,sec.section_no,i.instructor_name,sec.day_time,sec.room,sec.seat_capacity,sec.enrolled,(sec.seat_capacity-sec.enrolled) seats_left, r.registration_id
FROM sections sec JOIN courses c ON sec.course_id=c.course_id JOIN instructors i ON sec.instructor_id=i.instructor_id
JOIN semesters sem ON sec.semester_id=sem.semester_id AND sem.is_active=1
LEFT JOIN registrations r ON r.section_id=sec.section_id AND r.student_id=?
ORDER BY c.course_code,sec.section_no";
$stmt=$conn->prepare($sql); $stmt->bind_param('i',$student_id); $stmt->execute(); $rows=$stmt->get_result();
page_header('Offered Courses');
?>
<div class="page-heading"><div><p class="eyebrow">COURSE CATALOG</p><h1>Offered courses</h1><p class="muted">Compare section times, assigned instructors and seat availability.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Course</th><th>Section</th><th>Instructor</th><th>Schedule / Room</th><th>Seats</th><th>Action</th></tr></thead><tbody>
<?php if($rows->num_rows): while($r=$rows->fetch_assoc()): ?><tr>
<td><b><?=h($r['course_code'])?></b><small><?=h($r['course_title'])?> · <?=h($r['credit'])?> credits</small></td>
<td><?=h($r['section_no'])?></td><td><?=h($r['instructor_name'])?></td><td><?=h($r['day_time'])?><small><?=h($r['room'])?></small></td>
<td><b><?=h($r['seats_left'])?></b> / <?=h($r['seat_capacity'])?><small><?=h($r['enrolled'])?> enrolled</small></td>
<td><?php if($r['registration_id']): ?><span class="status">Registered</span><?php elseif((int)$r['seats_left']>0): ?><form method="post" action="register_course.php"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><input type="hidden" name="section_id" value="<?=(int)$r['section_id']?>"><button class="btn small" type="submit">Add course</button></form><?php else: ?><span class="muted">Full</span><?php endif; ?></td>
</tr><?php endwhile; else: ?><tr><td colspan="6" class="empty">No sections are currently offered for the active semester.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer(); ?>
