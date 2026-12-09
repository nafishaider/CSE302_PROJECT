<?php
require_once 'config.php'; require_role('admin');
$counts=[];
foreach(['users','students','courses','instructors','sections','registrations'] as $table) $counts[$table]=(int)$conn->query("SELECT COUNT(*) n FROM `$table`")->fetch_assoc()['n'];
page_header('Admin Dashboard');
?>
<div class="page-heading"><div><p class="eyebrow">SYSTEM ADMINISTRATION</p><h1>Admin dashboard</h1><p class="muted">Manage the academic catalog and review student registrations.</p></div><span class="pill">Administrator</span></div>
<div class="stats">
<?php foreach(['students'=>'Students','courses'=>'Courses','instructors'=>'Instructors','sections'=>'Sections','registrations'=>'Registrations'] as $key=>$label): ?><div class="stat"><small><?=h($label)?></small><strong><?=$counts[$key]?></strong></div><?php endforeach; ?>
</div>
<div class="admin-grid">
<a class="action-card" href="manage_students.php"><span>00</span><h3>Students</h3><p>Add students and update names, email addresses, IDs and departments.</p><b>Manage students →</b></a>
<a class="action-card" href="manage_courses.php"><span>01</span><h3>Courses</h3><p>Create and maintain the course catalog.</p><b>Manage courses →</b></a>
<a class="action-card" href="manage_instructors.php"><span>02</span><h3>Instructors</h3><p>Maintain instructor names and departments.</p><b>Manage instructors →</b></a>
<a class="action-card" href="manage_sections.php"><span>03</span><h3>Sections & seats</h3><p>Assign instructors, schedules, rooms and seat capacities.</p><b>Manage sections →</b></a>
<a class="action-card" href="admin_registrations.php"><span>04</span><h3>Registrations</h3><p>Review student course registrations.</p><b>View registrations →</b></a>
</div>
<?php page_footer(); ?>
